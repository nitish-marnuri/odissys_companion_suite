import React, { useEffect, useState } from "react";
import api from "../../api/client";
import { endpoints } from "../../api/endpoints";
import './staff-hub.css';

// Simple cache to avoid repeated pings
const SCHOOL_CACHE_KEY = 'odissys.school_id';
const getCachedSchoolId = () => {
  try { return sessionStorage.getItem(SCHOOL_CACHE_KEY); } catch { return null; }
};
const setCachedSchoolId = (id) => {
  try { if (id) sessionStorage.setItem(SCHOOL_CACHE_KEY, String(id)); } catch (err) {
    // Safe to log: indicates storage is unavailable (e.g., private mode); no sensitive data
    console.debug('ParticipantsQuickList: sessionStorage set failed:', err?.message || err);
  }
};

// Generic GET with minimal retry for 429 throttling
const getWithRetry = async (url, attempts = 3) => {
  let lastErr;
  for (let i = 0; i <= attempts; i++) {
    try {
      const resp = await api.get(url);
      return resp?.data ?? resp;
    } catch (e) {
      lastErr = e;
      const status = e?.response?.status;
      if (status === 429 && i < attempts) {
        const retryAfter = parseInt(e?.response?.headers?.['retry-after'] || '0', 10);
        const base = isNaN(retryAfter) ? Math.pow(2, i) * 250 : retryAfter * 1000;
        const jitter = Math.floor(Math.random() * 150);
        const delay = base + jitter;
        await new Promise(r => setTimeout(r, delay));
        continue;
      }
      break;
    }
  }
  throw lastErr;
};

const ParticipantCard = ({ name, status }) => {
  const safeStatus = (status || '').toLowerCase() === 'active' ? 'active' : 'dormant';
  return (
    <div className="sh-card__row">
      <span style={{ fontWeight: 600, color: '#111827', flex: 1 }}>{name}</span>
      <span className={`sh-badge ${safeStatus === 'active' ? 'sh-badge--active' : 'sh-badge--dormant'}`}>{safeStatus}</span>
    </div>
  );
};

const deriveSchoolIdFromOverview = (overview) => {
  const ids = overview?.school_ids;
  if (Array.isArray(ids) && ids.length > 0) return ids[0];
  return null;
};

const deriveSchoolId = (user) => {
  if (!user) return null;
  return (
    user.school_id ||
    user.assigned_school_id ||
    user?.school?.id ||
    (Array.isArray(user?.schoolsWithPivot) && user.schoolsWithPivot[0]?.id) ||
    (Array.isArray(user?.schools_with_pivot) && user.schools_with_pivot[0]?.id) ||
    (Array.isArray(user?.schools) && user.schools[0]?.id) ||
    null
  );
};

const deriveSchoolIdFromPing = (ping) => {
  if (!ping) return null;
  return (
    (Array.isArray(ping?.gatekeeper_schools) && ping.gatekeeper_schools[0]?.school_id) ||
    (Array.isArray(ping?.schoolsWithPivot) && ping.schoolsWithPivot[0]?.id) ||
    (Array.isArray(ping?.schools_with_pivot) && ping.schools_with_pivot[0]?.id) ||
    (Array.isArray(ping?.schools) && ping.schools[0]?.id) ||
    null
  );
};

const ParticipantsQuickList = () => {
  const [participants, setParticipants] = useState([]);
  const [schoolId, setSchoolId] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  useEffect(() => {
    let mounted = true;
    const run = async () => {
      setLoading(true);
      setError(null);
      try {
        // 0) Use cached school id to avoid repeated pings
        let schoolId = getCachedSchoolId();

        // 1) Prefer Staff Hub overview which returns school_ids
        if (!schoolId) {
          try {
            const ov = await getWithRetry('auth/staff-hub/overview/');
            schoolId = deriveSchoolIdFromOverview(ov);
          } catch (err) {
            // Safe to log status/message only
            console.debug('ParticipantsQuickList: overview fetch failed:', err?.response?.status || err?.message || err);
          }
        }

        // 2) Fall back to Staff Hub ping for assigned/gatekeeper schools
        if (!schoolId) {
          try {
            const pingData = await getWithRetry('auth/staff-hub/ping/');
            schoolId = deriveSchoolIdFromPing(pingData);
          } catch (err) {
            console.debug('ParticipantsQuickList: ping fetch failed:', err?.response?.status || err?.message || err);
          }
        }

        // 3) Final fallback to full user shape
        if (!schoolId) {
          try {
            const me = await getWithRetry(endpoints.fullUser);
            schoolId = deriveSchoolId(me);
          } catch (err) {
            console.debug('ParticipantsQuickList: user fetch failed:', err?.response?.status || err?.message || err);
          }
        }

        if (!schoolId) {
          throw new Error('No assigned school found for current user');
        }
  setCachedSchoolId(schoolId);
  setSchoolId(schoolId);

        const path = `auth/staff-hub/schools/${schoolId}/participants/simple/`;
        const data = await getWithRetry(path);
        if (mounted) {
          if (Array.isArray(data)) setParticipants(data);
          else if (Array.isArray(data?.results)) setParticipants(data.results);
          else if (Array.isArray(data?.data)) setParticipants(data.data);
          else throw new Error(data?.detail || data?.message || 'Unexpected response format');
        }
      } catch (e) {
        // Avoid dumping HTML into UI if server returned an HTML error page
        const msg = (() => {
          const raw = e?.response?.data;
          if (typeof raw === 'string') return 'Request failed. Please retry in a moment.';
          return e?.response?.data?.detail || e?.message || 'Failed to load participants';
        })();
        if (mounted) setError(msg);
  // Log full details for debugging (safe: status/message)
  console.debug('ParticipantsQuickList error:', e?.response?.status || e?.message || e);
      } finally {
        if (mounted) setLoading(false);
      }
    };
    run();
    return () => { mounted = false; };
  }, []);

  return (
    <div className="sh-card" style={{ maxWidth: 720, margin: '16px auto' }}>
      <div className="sh-card__header">
        <h3 className="sh-card__title">Participants Quick List</h3>
        <button
          disabled={!schoolId}
          onClick={async () => {
            if (!schoolId) return;
            try {
              const resp = await api.get(`auth/staff-hub/schools/${schoolId}/participants/simple/`, { params: { export: 'csv' }, responseType: 'blob' });
              const blob = new Blob([resp.data], { type: 'text/csv' });
              const url = window.URL.createObjectURL(blob);
              const a = document.createElement('a');
              a.href = url;
              a.download = `participants_quick_list_school_${schoolId}.csv`;
              document.body.appendChild(a);
              a.click();
              a.remove();
              window.URL.revokeObjectURL(url);
            } catch (e) {
              console.debug('ParticipantsQuickList download failed:', e?.response?.status || e?.message || e);
              alert('CSV download failed. Please try again.');
            }
          }}
          className="sh-btn sh-btn--primary"
        >Download CSV</button>
      </div>
      {loading && <div className="sh-card__meta">Loading...</div>}
      {error && <div className="sh-error" style={{ marginBottom: 8 }}>{String(error)}</div>}
      {Array.isArray(participants) && participants.length === 0 && !loading && !error && (
        <div className="sh-empty">No participants found.</div>
      )}
      <div className="sh-card__list">
        {Array.isArray(participants) && participants.map((p) => (
          <ParticipantCard key={p.id ?? p.uuid ?? Math.random()} name={p.name ?? `${p.first_name ?? ''} ${p.last_name ?? ''}`.trim()} status={p.status ?? p.state ?? 'unknown'} />
        ))}
      </div>
    </div>
  );
};

export default ParticipantsQuickList;
