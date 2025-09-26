#!/usr/bin/env python3
"""
Python port of scripts/run-staff-hub-gk-tests.sh

Feature parity:
- Seeds Laravel DB (optionally RoleScenarioSeeder only) using php artisan (host or docker exec)
- Gets API tokens for admin/staff users via artisan user:token
- Calls Staff Hub and Gatekeeper ping endpoints with those tokens
- Prints a compact matrix of allowed/denied for 4 scenarios (Admin/Staff x GK on/off)

Notes:
- All external commands (php artisan, docker, curl) are run via bash for Linux compatibility.
- Requires the php app folder at <repo_root>/php (same expectation as the shell script).
"""

from __future__ import annotations

import argparse
import json
import os
import shlex
import shutil
import sys
import tempfile
from pathlib import Path
from subprocess import PIPE, CalledProcessError, CompletedProcess, run
from typing import Any, Dict, Optional, Tuple


# ----------------------------- CLI ---------------------------------

def parse_args() -> argparse.Namespace:
    parser = argparse.ArgumentParser(
        description="Run Staff Hub / Gatekeeper access checks via API",
        formatter_class=argparse.ArgumentDefaultsHelpFormatter,
    )
    parser.add_argument("--base-url", default="http://localhost:8000", help="Base URL of the API server")
    parser.add_argument("--php", dest="php_path", default="php", help="Path to PHP executable")
    parser.add_argument("--php-path", dest="php_path", help=argparse.SUPPRESS)
    parser.add_argument("--school-id", type=int, default=1, help="School ID to use for gatekeeper toggling")
    parser.add_argument("--seed-only-scenario", action="store_true", help="Seed only RoleScenarioSeeder")
    parser.add_argument("--seed-only", dest="seed_only_scenario", action="store_true", help=argparse.SUPPRESS)
    parser.add_argument("--use-docker", action="store_true", help="Run artisan inside Docker container")
    parser.add_argument("--use-dockers", dest="use_docker", action="store_true", help=argparse.SUPPRESS)
    parser.add_argument("--container-name", default="laravel_web", help="Docker container name for laravel web")
    parser.add_argument("--admin-email", default="admin@odissys.test", help="Admin user email")
    parser.add_argument("--staff-email", default="staff@odissys.test", help="Staff user email")
    return parser.parse_args()


# --------------------------- Shell utils ----------------------------

def bash(cmd: str, cwd: Optional[Path] = None, check: bool = False, env: Optional[Dict[str, str]] = None) -> CompletedProcess:
    """Run a command string via bash, capturing output.

    We use bash explicitly to honor the user's request to keep calls in a bash shell.
    """
    return run(cmd, shell=True, executable="/bin/bash", cwd=str(cwd) if cwd else None, env=env, stdout=PIPE, stderr=PIPE, text=True)


def which(cmd: str) -> Optional[str]:
    return shutil.which(cmd)


def repo_root_from_here() -> Path:
    here = Path(__file__).resolve()
    return here.parent.parent


# ------------------------ Laravel helpers ---------------------------

class LaravelContext:
    def __init__(self, base_url: str, php_path: str, use_docker: bool, container_name: str, school_id: int) -> None:
        self.base_url = base_url.rstrip("/")
        self.php_path = php_path
        self.use_docker = use_docker
        self.container_name = container_name
        self.school_id = school_id
        self.repo_root = repo_root_from_here()
        self.php_dir = self.repo_root / "php"

    def validate_environment(self) -> None:
        if not self.php_dir.is_dir():
            fail(f"PHP app folder not found at '{self.php_dir}'.")

        if self.use_docker:
            if which("docker") is None:
                fail("Docker not found in PATH but --use-docker was provided.")
            # Check container is running and visible in `docker ps` names
            cp = bash("docker ps --format '{{.Names}}' | cat")
            if cp.returncode != 0:
                fail(f"Failed to run 'docker ps': {cp.stderr.strip()}")
            names = [line.strip() for line in cp.stdout.splitlines() if line.strip()]
            if self.container_name not in names:
                fail(f"Docker container '{self.container_name}' not found/running.")
        else:
            if which(self.php_path) is None:
                fail(f"PHP executable '{self.php_path}' not found. Install PHP or use --use-docker.")

    def run_artisan(self, *args: str) -> CompletedProcess:
        quoted = " ".join(shlex.quote(a) for a in args)
        if self.use_docker:
            # mirror: docker exec -i -w /var/www <container> <php> artisan ...
            cmd = f"docker exec -i -w /var/www {shlex.quote(self.container_name)} {shlex.quote(self.php_path)} artisan {quoted}"
            return bash(cmd)
        else:
            cmd = f"{shlex.quote(self.php_path)} artisan {quoted}"
            return bash(cmd, cwd=self.php_dir)


def seed_database(ctx: LaravelContext, seed_only_scenario: bool) -> None:
    if seed_only_scenario:
        cp = ctx.run_artisan("db:seed", "--class=Database\\Seeders\\RoleScenarioSeeder")
    else:
        cp = ctx.run_artisan("db:seed", "--class=DatabaseSeeder")
    if cp.returncode != 0:
        fail(f"Seeding failed with exit code {cp.returncode}\n{cp.stderr.strip()}")


def get_token(ctx: LaravelContext, email: str) -> str:
    cp = ctx.run_artisan("user:token", email)
    if cp.returncode != 0:
        fail(f"Failed to get token for {email}: {cp.stderr.strip()}")
    token = cp.stdout.replace("\r", "").replace("\n", "").strip()
    return token


def set_gatekeeper_flag(ctx: LaravelContext, email: str, on: bool) -> None:
    if on:
        _ = ctx.run_artisan("user:make-gatekeeper", email, str(ctx.school_id))
    else:
        _ = ctx.run_artisan("user:make-gatekeeper", email, str(ctx.school_id), "--unset")
    # Ignore return codes here like the bash script (best-effort)


# ----------------------- HTTP invocation ----------------------------

class HttpResult:
    def __init__(self, status: int, body_file: Path):
        self.status = status
        self.body_file = body_file

    @property
    def ok(self) -> bool:
        return 200 <= self.status < 300


def invoke_api(ctx: LaravelContext, path: str, token: str) -> HttpResult:
    url = f"{ctx.base_url}/{path.lstrip('/')}"

    # Create temp file for body (mirrors bash behavior)
    fd, body_path = tempfile.mkstemp(prefix="staffhub_gk_", suffix=".json")
    os.close(fd)
    body_file = Path(body_path)

    status: int = 0

    # Prefer curl if available to mirror the shell script closely
    curl_path = which("curl")
    if curl_path:
        # -sS: silent with errors; -o body; -w status
        cmd = (
            f"{shlex.quote(curl_path)} -sS -o {shlex.quote(str(body_file))} "
            f"-w '%{{http_code}}' -H {shlex.quote(f'Authorization: Bearer {token}')} "
            f"{shlex.quote(url)}"
        )
        cp = bash(cmd)
        if cp.returncode == 0:
            try:
                status = int(cp.stdout.strip() or "0")
            except ValueError:
                status = 0
        else:
            # Fallback to urllib
            status = _urllib_fetch(url, token, body_file)
    else:
        status = _urllib_fetch(url, token, body_file)

    return HttpResult(status=status, body_file=body_file)


def _urllib_fetch(url: str, token: str, out_file: Path) -> int:
    try:
        from urllib import request, error
        req = request.Request(url, headers={"Authorization": f"Bearer {token}"})
        try:
            with request.urlopen(req) as resp:
                status = resp.getcode() or 0
                data = resp.read().decode("utf-8", "ignore")
        except error.HTTPError as e:  # capture 4xx/5xx bodies
            status = e.code or 0
            try:
                data = e.read().decode("utf-8", "ignore")
            except Exception:
                data = ""
        except Exception:
            status = 0
            data = ""
        try:
            out_file.write_text(data, encoding="utf-8")
        except Exception:
            pass
        return int(status)
    except Exception:
        # Final fallback: write nothing and return 0
        return 0


# ------------------------- JSON helpers -----------------------------

def json_get(file_path: Path, key: str) -> str:
    try:
        raw = file_path.read_text(encoding="utf-8", errors="ignore")
        obj = json.loads(raw)
    except Exception:
        return ""

    def find_key(o: Any, k: str) -> Any:
        if isinstance(o, dict):
            if k in o:
                return o[k]
            for v in o.values():
                r = find_key(v, k)
                if r is not None:
                    return r
        elif isinstance(o, list):
            for it in o:
                r = find_key(it, k)
                if r is not None:
                    return r
        return None

    v = find_key(obj, key)
    if isinstance(v, bool):
        return "true" if v else "false"
    if v is None:
        return ""
    return str(v)


def trunc12(s: str) -> str:
    if not s:
        return "<none>"
    return (s[:12] + "...") if len(s) > 12 else s


def fmt(v: str) -> str:
    return v if v else "<unknown>"


# -------------------------- Scenarios -------------------------------

def show_scenario_result(label: str, hub: HttpResult, gk: HttpResult) -> None:
    hub_message = json_get(hub.body_file, "message")
    gk_message = json_get(gk.body_file, "message")
    hub_detail = json_get(hub.body_file, "detail")
    gk_detail = json_get(gk.body_file, "detail")

    hub_allowed = "True" if hub.ok else "False"
    gk_allowed = "True" if gk.ok else "False"

    is_staff = json_get(hub.body_file, "is_staff")
    is_gatekeeper = json_get(hub.body_file, "is_gatekeeper") or json_get(gk.body_file, "is_gatekeeper")

    if not is_staff:
        is_staff = "true" if hub.ok else "false"
    if not is_gatekeeper:
        is_gatekeeper = "true" if gk.ok else "false"

    print()
    print(label)
    print(f"  is_staff: {fmt(is_staff)}  is_gatekeeper: {fmt(is_gatekeeper)}")
    print(f"  Staff Hub (outer shell):  {hub_allowed}  [status: {hub.status:03d}]")
    if not hub.ok:
        if hub_detail:
            print(f"    detail: {hub_detail}")
        else:
            try:
                raw = hub.body_file.read_text(encoding="utf-8", errors="ignore").replace("\n", " ").replace("\r", "")
                if raw:
                    print(f"    detail: {raw}")
            except Exception:
                pass
    print(f"  Gatekeeper dashboard:     {gk_allowed}   [status: {gk.status:03d}]")
    if not gk.ok:
        if gk_detail:
            print(f"    detail: {gk_detail}")
        else:
            try:
                raw2 = gk.body_file.read_text(encoding="utf-8", errors="ignore").replace("\n", " ").replace("\r", "")
                if raw2:
                    print(f"    detail: {raw2}")
            except Exception:
                pass


# ---------------------------- Main ---------------------------------

def main() -> int:
    ns = parse_args()

    ctx = LaravelContext(
        base_url=ns.base_url,
        php_path=ns.php_path,
        use_docker=ns.use_docker,
        container_name=ns.container_name,
        school_id=ns.school_id,
    )

    ctx.validate_environment()

    # Seeding
    seed_database(ctx, ns.seed_only_scenario)

    # Tokens
    admin_token = get_token(ctx, ns.admin_email)
    staff_token = get_token(ctx, ns.staff_email)

    print("Tokens acquired (first 12 chars):")
    print(f" admin ({ns.admin_email}): {trunc12(admin_token)}")
    print(f" staff ({ns.staff_email}): {trunc12(staff_token)}")

    print()
    print(f"Running scenarios (SchoolId={ctx.school_id})")

    # 1) Admin GK OFF
    set_gatekeeper_flag(ctx, ns.admin_email, False)
    hub1 = invoke_api(ctx, "api/auth/staff-hub/ping/", admin_token)
    gk1 = invoke_api(ctx, "api/auth/gatekeeper/ping/", admin_token)
    show_scenario_result("1) Admin (GK OFF)", hub1, gk1)

    # 2) Admin GK ON
    set_gatekeeper_flag(ctx, ns.admin_email, True)
    hub2 = invoke_api(ctx, "api/auth/staff-hub/ping/", admin_token)
    gk2 = invoke_api(ctx, "api/auth/gatekeeper/ping/", admin_token)
    show_scenario_result("2) Admin (GK ON)", hub2, gk2)

    # 3) Staff GK OFF
    set_gatekeeper_flag(ctx, ns.staff_email, False)
    hub3 = invoke_api(ctx, "api/auth/staff-hub/ping/", staff_token)
    gk3 = invoke_api(ctx, "api/auth/gatekeeper/ping/", staff_token)
    show_scenario_result("3) Staff (GK OFF)", hub3, gk3)

    # 4) Staff GK ON
    set_gatekeeper_flag(ctx, ns.staff_email, True)
    hub4 = invoke_api(ctx, "api/auth/staff-hub/ping/", staff_token)
    gk4 = invoke_api(ctx, "api/auth/gatekeeper/ping/", staff_token)
    show_scenario_result("4) Staff (GK ON)", hub4, gk4)

    print()
    print("Done.")
    return 0


def fail(msg: str) -> None:
    print(msg, file=sys.stderr)
    sys.exit(1)


if __name__ == "__main__":
    sys.exit(main())
