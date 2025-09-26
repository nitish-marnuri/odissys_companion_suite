@echo off
tree /F /A ^
  | findstr /V ".venv" ^
  | findstr /V "venv" ^
  | findstr /V "__pycache__" ^
  | findstr /V ".pyc" ^
  | findstr /V "node_modules" ^
  | findstr /V "dist" ^
  | findstr /V "dist-ssr" ^
  | findstr /V ".log" ^
  | findstr /V "npm-debug.log" ^
  | findstr /V "yarn-debug.log" ^
  | findstr /V "yarn-error.log" ^
  | findstr /V "pnpm-debug.log" ^
  | findstr /V "lerna-debug.log" ^
  | findstr /V ".vscode" ^
  | findstr /V ".idea" ^
  | findstr /V ".DS_Store" ^
  | findstr /V ".suo" ^
  | findstr /V ".ntvs" ^
  | findstr /V ".njsproj" ^
  | findstr /V ".sln" ^
  | findstr /V ".sw" ^
  | findstr /V "yarn.lock" ^
  | findstr /V ".env" ^
  | findstr /V ".env.backup" ^
  | findstr /V "docker-compose.override.yml" ^
  | findstr /V "Homestead.json" ^
  | findstr /V "Homestead.yaml" ^
  | findstr /V "public\hot" ^
  | findstr /V "public\storage" ^
  | findstr /V "storage" ^
  | findstr /V "vendor" ^
  | findstr /V ".phpunit.result.cache" ^
  > project_structure.txt
