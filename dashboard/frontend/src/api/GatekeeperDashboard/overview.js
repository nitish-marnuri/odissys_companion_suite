import api from "../client";

// NOTE: relative to endpoints.BASE_URL (http://localhost:8000/api/)
export const getSchoolOverview = () => api.get("auth/gatekeeper/dashboard/overview/");
