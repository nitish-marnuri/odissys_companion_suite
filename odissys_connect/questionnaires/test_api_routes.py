import requests

BASE_URL = "http://127.0.0.1:8000/api/questionnaires"
TOKEN = ""  # input your inside the quotations token!
HEADERS = {"Authorization": f"Bearer {TOKEN}"}

ENDPOINTS = {
    "scws/": {},
    "scws/by-id/": {"id": 1},
    "scws/stats/": {},
    "scws/school/1/completion-rate/": {},
    "sdq/": {},
    "sdq/by-id/": {"id": 1},
    "sdq/stats/": {},
    "sdq/school/1/completion-rate/": {},
    "resilience/": {},
    "resilience/by-id/": {"id": 1},
    "resilience/stats/": {},
    "resilience/school/1/completion-rate/": {},
    "participant-feedback/": {},
    "participant-feedback/by-id/": {"id": 1},
    "participant-feedback/stats/": {},
    "participant-feedback/school/1/completion-rate/": {},
    "scw/questionnaires/": {},
    "scw/questionnaires/by-participant/": {"participant_id": 1},
    "scw/questionnaires/completed/": {},
}

"""

Loops through each endpoint and tests them. 

This script checks if a JSON response is returned, if so, great!

If not, it'll fail.

For merge-request purposes, delete me at a later point or IDEALLY, convert into tests to input into `tests.py`

"""


for endpoint, params in ENDPOINTS.items():
    url = f"{BASE_URL}/{endpoint}"
    try:
        request = requests.get(url, headers=HEADERS, params=params)
        if request.ok and request.headers.get("Content-Type", "").startswith(
            "application/json"
        ):
            print(f"Returned a JSON, all OK! :) {url}")
        else:
            print(
                f"Failed! Did not return a JSON {url} -> {request.status_code}, {request.text[:120]}"
            )
    except Exception as e:
        print(f"Error for URL {url} -> {e}")
