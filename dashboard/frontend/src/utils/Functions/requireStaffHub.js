import { redirect } from 'react-router-dom';
import { isAuthenticated } from './auth';
import { getAndSetCacheUserInfo } from '../../api/Services/authService';
import { hubPing } from '../../api/StaffHub/ping';

// In-memory cache for hub capabilities (fetched from /api/staff-hub/ping).
const _hubCache = { }; // token -> { data, fetchedAt }
const TTL = 30000; // 30s
const now = () => Date.now();

export async function requireStaffHub() {
  if (!isAuthenticated()) return redirect('/login');
  const token = localStorage.getItem('token');
  if (!token) return redirect('/login');

  const cached = _hubCache[token];
  if (cached && (now() - cached.fetchedAt) < TTL) {
    return cached.data; // loader data
  }

  try {
    const data = await hubPing();
    _hubCache[token] = { data, fetchedAt: now() };
    // Optionally ensure base user cached for rest of app.
    try { await getAndSetCacheUserInfo(); } catch { /* non-fatal */ }
    return data;
  } catch (e) {
  // If request fails due to auth issues redirect out; enforce staff-only on 403.
  const status = e?.response?.status;
  if (status === 401) return redirect('/login');
  if (status === 403) return redirect('/home');
  return { error: true, message: 'Failed to load capabilities' };
  }
}
