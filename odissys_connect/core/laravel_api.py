import requests
from django.conf import settings
from rest_framework.exceptions import AuthenticationFailed, APIException

LARAVEL_API_URL = settings.PHP_API_BASE_URL


def laravel_login(email, password):
    url = f"{LARAVEL_API_URL}/login"
    try:
        response = requests.post(url, json={"email": email, "password": password})
        if response.status_code == 200:
            return response.json()
        elif response.status_code == 401:
            raise AuthenticationFailed("Invalid Login Credentials")
        else:
            raise Exception(f"Login failed : {response.status_code} - {response.text}")
    except requests.exceptions.RequestException as e:
        raise APIException(f"Login failed due to network error: {str(e)}")


def laravel_get_user(token):
    url = f"{LARAVEL_API_URL}/me"
    try:
        response = requests.get(url, headers={"Authorization": f"Bearer {token}"})
        if response.status_code == 200:
            return response.json()
        elif response.status_code == 401:
            raise Exception("Login token invalid or expired")
        else:
            raise APIException(
                f"Get user error: {response.status_code} - {response.text}"
            )
    except requests.exceptions.RequestException as e:
        raise APIException(
            f"Login toen verification failed due to network error: {str(e)}"
        )


def laravel_get_full_user(token):
    url = f"{LARAVEL_API_URL}/me/all"
    try:
        response = requests.get(url, headers={"Authorization": f"Bearer {token}"})
        if response.status_code == 200:
            return response.json()
        elif response.status_code == 401:
            raise Exception("Login token invalid or expired")
        else:
            raise APIException(
                f"Get user error: {response.status_code} - {response.text}"
            )
    except requests.exceptions.RequestException as e:
        raise APIException(
            f"Login token verification failed due to network error: {str(e)}"
        )


def logout_user_from_laravel(token):
    res = requests.post(
        f"{LARAVEL_API_URL}/logout", headers={"Authorization": f"Bearer {token}"}
    )
    if res.status_code == 200:
        return True
    return False


def laravel_forgot_password(email):
    url = f"{LARAVEL_API_URL}/forgot-password"
    try:
        response = requests.post(url, json={"email": email})
        if response.status_code == 200:
            return response.json()
        else:
            raise APIException(
                f"Forgot password failed: {response.status_code} - {response.text}"
            )
    except requests.exceptions.RequestException as e:
        raise APIException(f"Forgot password failed due to network error: {str(e)}")


def laravel_reset_password(email, token, password, password_confirmation):
    url = f"{LARAVEL_API_URL}/reset-password"
    payload = {
        "email": email,
        "token": token,
        "password": password,
        "password_confirmation": password_confirmation,
    }
    try:
        response = requests.post(url, json=payload)
        if response.status_code == 200:
            return response.json()
        else:
            raise APIException(
                f"Reset password failed: {response.status_code} - {response.text}"
            )
    except requests.exceptions.RequestException as e:
        raise APIException(f"Reset password failed due to network error: {str(e)}")


def laravel_register(
    email, forename, surname, user_type, password, password_confirmation
):
    url = f"{LARAVEL_API_URL}/register"
    payload = {
        "email": email,
        "forename": forename,
        "surname": surname,
        "type": user_type,
        "password": password,
        "password_confirmation": password_confirmation,
    }

    try:
        response = requests.post(url, json=payload)
        if response.status_code in (200, 201):
            return response.json()
        else:
            raise APIException(
                f"Registration failed: {response.status_code} - {response.text}"
            )
    except requests.exceptions.RequestException as e:
        raise APIException(
            f"Registration request failed due to network error: {str(e)}"
        )


def laravel_get_data(endpoint, token):
    """

    Other apps/pieces of code may need to query the Laravel API endpoints for whatever reason...
    This is a generalised method to take an endpoint and token, and return a JSON response.

    """
    url = f"{LARAVEL_API_URL}/{endpoint}"
    try:
        response = requests.get(url, headers={"Authorization": f"Bearer {token}"})
        if response.status_code == 200:
            return response.json()
        elif response.status_code == 401:
            raise Exception("Login token invalid !!! Please try again. ")
        else:
            raise APIException(
                f"Error fetching response...: {response.status_code} - {response.text}"
            )
    except requests.exceptions.RequestException as e:
        raise APIException(f"Network issue....: {str(e)}")


def laravel_get_users_by_role(role, token):
    """
    Fetches a list of users from the Laravel API based on their role.

    Args:
        role (str): The user role to filter by (e.g., 'admin', 'staff', 'practitioner').
        token (str): The authentication token for the Laravel API.

    Returns:
        dict: A dictionary containing the list of users.

    Raises:
        APIException: If the API call fails or returns an error status code.
    """
    url = f"{LARAVEL_API_URL}/users-by-role?role={role}"

    try:
        response = requests.get(url, headers={"Authorization": f"Bearer {token}"})
        if response.status_code == 200:
            return response.json()
        elif response.status_code == 400:
            # Handle invalid role specifically
            error_details = response.json().get(
                "error", "Invalid role provided to API."
            )
            raise APIException(f"API request error: {error_details}")
        else:
            # Handle other general API errors
            raise APIException(
                f"Error fetching users by role: {response.status_code} - {response.text}"
            )
    except requests.exceptions.RequestException as e:
        # Handle network or connection errors
        raise APIException(f"Network error when fetching users by role: {str(e)}")


def laravel_get_all_users(token=None):
    """
    Fetch all users from Laravel API.

    Args:
        token (str, optional): Bearer token for authentication if required.

    Returns:
        dict: JSON response from Laravel API.

    Raises:
        APIException: If request fails or API returns error.
    """
    url = f"{LARAVEL_API_URL}/users"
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
            raise APIException(
                f"Error fetching users: {response.status_code} - {response.text}"
            )
    except requests.exceptions.RequestException as e:
        raise APIException(f"Network error when fetching users: {str(e)}")
