import api from '../client';

export async function hubPing() {
  const res = await api.get('auth/staff-hub/ping/');
  // Laravel/Django returns capability flags:
  // { message, user_id, user_type, is_admin, is_staff, is_gatekeeper, gatekeeper_schools }
  return res.data;
}
