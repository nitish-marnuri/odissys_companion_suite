import requests
from django.conf import settings
from django.utils.timezone import now
import pandas as pd
import json
from rest_framework.exceptions import APIException
from school.utility import yes_no_enum, yes_no_bool, safe_value

class SchoolService:
    
    
    @staticmethod
    def approve_onboarding_request(onboarding_request, auth_header, reviewer_id):
        """
        Handles the approval workflow for a school onboarding request.
        Creates the school and school-user in the PHP API.
        Updates the onboarding request status to APPROVED.
        """
        headers = {"Authorization": auth_header}

        # School payload
        school_payload = {
            "name": onboarding_request.name,
            "emails": onboarding_request.emails or "",
            "address": onboarding_request.address,
            "postcode": onboarding_request.postcode,
            "sector": onboarding_request.sector,
            "type": onboarding_request.type,
            "medium": onboarding_request.medium,
            "aln": onboarding_request.aln,
            "local_authority": onboarding_request.local_authority or "",
            "website": onboarding_request.website or "",
            "telephone": onboarding_request.telephone or "",
            "religious_charter": onboarding_request.religious_charter or "",
            "subscribed": 1,
            "logo": onboarding_request.logo or "",
            "status": "Active",
            "school_number": onboarding_request.school_number or "",
        }

        # Create school in PHP API
        try:
            school_response = requests.post(f"{settings.PHP_API_BASE_URL}/schools", json=school_payload, headers=headers)
            if school_response.status_code == 409:
                return {"error": "A school with the same name and postcode already exists."}, 409
            school_response.raise_for_status()
            school_id = school_response.json().get("id")
            if not school_id:
                return {"error": "School creation succeeded but no ID returned from PHP API."}, 500
        except requests.RequestException as e:
            return {"error": f"Failed to create school in PHP system: {str(e)}"}, 502

        # Create school-user relationship
        try:
            user_payload = {
                "school_id": school_id,
                "user_id": onboarding_request.submitted_by_id,
                "is_gatekeeper": True,
                "is_dsl": False,
            }
            user_response = requests.post(f"{settings.PHP_API_BASE_URL}/school-users", json=user_payload, headers=headers)
            if user_response.status_code not in [200, 201, 409]:
                raise requests.RequestException(user_response.text)
        except requests.RequestException as e:
            try:
                requests.delete(f"{settings.PHP_API_BASE_URL}/schools/{school_id}", headers=headers)
            except requests.RequestException:
                pass
            return {"error": f"Failed to create school user in PHP system: {str(e)}"}, 502

        # Update onboarding request
        onboarding_request.status = "APPROVED"
        onboarding_request.reviewed_by = reviewer_id
        onboarding_request.reviewed_at = now()
        onboarding_request.save()

        return {"message": "School onboarding approved successfully.", "school_id": school_id, "school_name": onboarding_request.name}, 200


    @staticmethod
    def create_participants_from_excel(file_path, auth_header, school_id):
        API_URL = f"{settings.PHP_API_BASE_URL}/participants"
        headers = {
            "Authorization": auth_header,
            "Accept": "application/json",
            "Content-Type": "application/json"
        }

        # Load all sheets
        details_df = pd.read_excel(file_path, sheet_name="Participant Details")
        ace_df = pd.read_excel(file_path, sheet_name="Adverse childhood experiences")
        vuln_df = pd.read_excel(file_path, sheet_name="Vulnerable behaviours")
        behav_df = pd.read_excel(file_path, sheet_name="Challenging behaviours")
        outcome_df = pd.read_excel(file_path, sheet_name="Desired outcomes")

        # Normalize columns: lowercase + strip
        def normalize_columns(df):
            df.columns = [str(c).strip().lower() for c in df.columns]
            return df

        details_df = normalize_columns(details_df)
        ace_df = normalize_columns(ace_df)
        vuln_df = normalize_columns(vuln_df)
        behav_df = normalize_columns(behav_df)
        outcome_df = normalize_columns(outcome_df)

        results = []

        for i in range(len(details_df)):
            try:
                ace_row = ace_df.iloc[i] if i < len(ace_df) else {}
                behav_row = behav_df.iloc[i] if i < len(behav_df) else {}
                vuln_row = vuln_df.iloc[i] if i < len(vuln_df) else {}
                outcome_row = outcome_df.iloc[i] if i < len(outcome_df) else {}

                payload = {
                    # Participant details
                    "school_id": school_id, 
                    "name": safe_value(details_df.iloc[i].get("participant name"), f"Participant {i+1}"),
                    "dob": str(safe_value(details_df.iloc[i].get("date of birth"), "")),
                    "photo_consent": yes_no_bool(details_df.iloc[i].get("photo consent", "no")),
                    "sensitive_areas": str(details_df.iloc[i].get(
                        "any areas of sensitivity that should not be discussed with the participant", ""
                    )),

                    # ACE 
                    "ace_pha": yes_no_enum(ace_row.get("physical abuse", "unknown")),
                    "ace_ema": yes_no_enum(ace_row.get("emotional abuse", "unknown")),
                    "ace_sea": yes_no_enum(ace_row.get("sexual abuse", "unknown")),
                    "ace_phn": yes_no_enum(ace_row.get("physical neglect", "unknown")),
                    "ace_emn": yes_no_enum(ace_row.get("emotional neglect", "unknown")),
                    "ace_hmi": yes_no_enum(ace_row.get("household mental illness", "unknown")),
                    "ace_inr": yes_no_enum(ace_row.get("incarcerated relative", "unknown")),
                    "ace_hsm": yes_no_enum(ace_row.get("household substance abuse", "unknown")),
                    "ace_hda": yes_no_enum(ace_row.get("household domestic abuse", "unknown")),
                    "ace_paa": yes_no_enum(ace_row.get("parental abandonment", "unknown")),
                    "ace_notes": str(ace_row.get("if possible, please elaborate on any aces", "")),

                    # Behaviour
                    "behaviour_asb": yes_no_bool(behav_row.get("asb / offending", "no")),
                    "behaviour_truanting": yes_no_bool(behav_row.get("traunting / attendance concerns", "no")),
                    "behaviour_risk_taking": yes_no_bool(behav_row.get("risk taking", "no")),
                    "behaviour_exclusion": yes_no_bool(behav_row.get("school exclusion", "no")),
                    "behaviour_defiance": yes_no_bool(behav_row.get("general defiance", "no")),
                    "behaviour_bullying": yes_no_bool(behav_row.get("bullying (perpetrator)", "no")),
                    "behaviour_anger": yes_no_bool(behav_row.get("anger / agression", "no")),
                    "behaviour_peer_concerns": yes_no_bool(behav_row.get("peer concerns", "no")),
                    "behaviour_notes": str(behav_row.get("please elaborate on any challenging behaviours", "")),

                    # Vulnerabilities
                    "vuln_lse": yes_no_bool(vuln_row.get("low self-esteem", "no")),
                    "vuln_lic": yes_no_bool(vuln_row.get("low-in confidence", "no")),
                    "vuln_por": yes_no_bool(vuln_row.get("poor relationships", "no")),
                    "vuln_lsb": yes_no_bool(vuln_row.get("low sense of belonging", "no")),
                    "vuln_hia": yes_no_bool(vuln_row.get("high anxiety", "no")),
                    "vuln_nef": yes_no_bool(vuln_row.get("negative feeling/ low in optimism", "no")),
                    "vuln_bul": yes_no_bool(vuln_row.get("bullying (victim)", "no")),
                    "vuln_seh": yes_no_bool(vuln_row.get("self harm", "no")),
                    "vuln_his": yes_no_bool(vuln_row.get("high stress", "no")),
                    "vuln_ber": yes_no_bool(vuln_row.get("bereavement / grief", "no")),
                    "vuln_pec": yes_no_bool(vuln_row.get("peer concerns", "no")),
                    "vuln_notes": str(vuln_row.get("please elaborate on any vulnerabilities", "")),

                    # Outcomes
                    "outcome_behaviour": yes_no_bool(outcome_row.get("improvement in behaviour", "no")),
                    "outcome_attitude": yes_no_bool(outcome_row.get("improvement in attitude", "no")),
                    "outcome_attendance": yes_no_bool(outcome_row.get("improvement in attendance", "no")),
                    "outcome_self_esteem": yes_no_bool(outcome_row.get("improvement in self-esteem / self-worth", "no")),
                    "outcome_confidence": yes_no_bool(outcome_row.get("improvement in confidence", "no")),
                    "outcome_positivity": yes_no_bool(outcome_row.get("improvement in positivity", "no")),
                    "outcome_notes": str(outcome_row.get("please detail any other outcomes", "")),
                }

                payload = json.loads(json.dumps(payload, default=str))

                response = requests.post(API_URL, json=payload, headers=headers)

                if response.status_code == 201:
                    results.append({"row": i+1, "status": "success", "data": response.json()})
                else:
                    results.append({"row": i+1, "status": "failed", "error": response.json()})

            except Exception as e:
                results.append({"row": i+1, "status": "failed", "error": str(e)})
                continue

        return results
    
    @staticmethod
    def get_all_schools():
        """
        Fetches all schools from the PHP API.
        """
        url = f"{settings.PHP_API_BASE_URL}/schools"
       

        try:
            response = requests.get(url)
            response.raise_for_status()
            return response.json(), response.status_code
        except requests.RequestException as e:
            return {"error": f"Failed to fetch schools: {str(e)}"}, 502
        
    @staticmethod
    def laravel_get_school_users(school_id, token=None):
        """
        Fetch users assigned to a specific school from Laravel API.
        """
        url = f"{settings.PHP_API_BASE_URL}/school-users/school/{school_id}"
        headers = {}
        if token:
            headers["Authorization"] = f"Bearer {token}"

        try:
            response = requests.get(url, headers=headers)
            if response.status_code == 200:
                return response.json()
            elif response.status_code == 401:
                raise Exception("Authentication required or token invalid")
            else:
                raise APIException(f"Error fetching school users: {response.status_code} - {response.text}")
        except requests.exceptions.RequestException as e:
            raise APIException(f"Network error when fetching school users: {str(e)}")
    
    @staticmethod
    def update_school_user(pivot_id, school_id, user_id, is_gatekeeper=False, is_dsl=False, auth_header=None):
        headers = {"Authorization": auth_header, "Accept": "application/json"}
        payload = {
            "school_id": school_id,
            "user_id": user_id,
            "is_gatekeeper": is_gatekeeper,
            "is_dsl": is_dsl,
        }

        try:
            resp = requests.put(
                f"{settings.PHP_API_BASE_URL}/school-users/{pivot_id}",
                json=payload,
                headers=headers
            )
            resp.raise_for_status()
            return resp.json(), resp.status_code
        except requests.RequestException as e:
            return {"error": f"Failed to update school user: {str(e)}"}, 502