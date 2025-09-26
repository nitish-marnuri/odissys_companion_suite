import api from "../client"; // Adjust if Axios instance lives elsewhere

// Relative to endpoints.BASE_URL (http://localhost:8000/api/)
const BASE = "auth/gatekeeper";

export const getStaffList = () => api.get(`${BASE}/staff/`);
export const editTrustedStaff = (staffId, data) => api.put(`${BASE}/staff/${staffId}/edit/`, data);
export const toggleStaffStatus = (staffId) => api.post(`${BASE}/staff/${staffId}/toggle-status/`);
export const getAuditLog = () => api.get(`${BASE}/staff/audit-log/`);