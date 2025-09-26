import { redirect } from 'react-router-dom';
import { isAuthenticated } from './auth';
import { getCachedUser, getAndSetCacheUserInfo } from '../../api/Services/authService';
import { gatekeeperPing } from '../../api/GatekeeperDashboard/ping';

// In-memory (tab-scoped) cache for gatekeeper status keyed by token.
// Shape: { token: { gatekeeper: boolean, fetchedAt: number } }
const _gkCache = {};
const TTL_MS = 30_000; // 30s TTL (adjust as needed)
const STALE_REVALIDATE_MS = 15_000; // optional background refresh threshold

const now = () => Date.now();

async function fetchGatekeeperStatus(token) {
  try {
    const data = await gatekeeperPing();
    const isGatekeeper = (data.message === 'gatekeeper ok') && Array.isArray(data.gatekeeper_schools) && data.gatekeeper_schools.length > 0;
    _gkCache[token] = { gatekeeper: isGatekeeper, fetchedAt: now() };
    return isGatekeeper;
  } catch {
    // Treat transient failures (e.g., 429, 5xx) as "unknown"; don't evict cache
    // so the route doesn't bounce users out during brief blips.
    const prev = _gkCache[token];
    if (prev && (now() - prev.fetchedAt) < TTL_MS) {
      return prev.gatekeeper;
    }
    return true; // be permissive on first attempt to avoid UX bounce; downstream pages will handle auth
  }
}

// Gatekeeper route guard: requires authentication AND gatekeeper flag in cached user pivot data.
// Redirects non-gatekeepers to /home.
export const requireGatekeeper = async () => {
  if (!isAuthenticated()) {
    return redirect('/login');
  }

  // Ensure we have user cached (for broader app use) but gatekeeper truth comes from ping.
  let user = getCachedUser();
  if (!user) {
    try { user = await getAndSetCacheUserInfo(); } catch { return redirect('/login'); }
  }

  const token = localStorage.getItem('token');
  if (!token) return redirect('/login');

  const cached = _gkCache[token];
  const age = cached ? now() - cached.fetchedAt : Infinity;

  if (!cached || age > TTL_MS) {
    const ok = await fetchGatekeeperStatus(token);
    if (!ok) return redirect('/home');
    return null;
  }

  // Cached and fresh enough; optionally soft refresh if half TTL passed.
  if (age > STALE_REVALIDATE_MS) {
    // Fire and forget revalidation.
    fetchGatekeeperStatus(token); // no await
  }

  if (!cached.gatekeeper) return redirect('/home');
  return null;
};

// Manual invalidation utility (export if needed elsewhere)
export const invalidateGatekeeperCache = () => {
  const token = localStorage.getItem('token');
  if (token) delete _gkCache[token];
};
