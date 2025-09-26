import api from "../client";

const BASE = "auth/gatekeeper";

export const getGatekeeperSettings = async (schoolId) => {
  const resp = await api.get(`${BASE}/schools/${schoolId}/settings/`);
  return resp.data; // { school_id, settings, updated_at }
};

export const updateGatekeeperSettings = async (schoolId, payload) => {
  const resp = await api.put(`${BASE}/schools/${schoolId}/settings/`, payload);
  return resp.data;
};
