import { useEffect, useState } from 'react';
import client from '../../api/client';
import './staff-hub.css';

const SCHOOL_CACHE_KEY = 'staffHub.currentSchoolId';
const getCachedSchoolId = () => { try { return sessionStorage.getItem(SCHOOL_CACHE_KEY); } catch { return null; } };
const setCachedSchoolId = (id) => { try { if (id) sessionStorage.setItem(SCHOOL_CACHE_KEY, String(id)); } catch (err) { console.debug('InterventionsSummary: sessionStorage set failed:', err?.message || err); } };

async function getWithRetry(path, tries = 2) {
  let delay = 250;
  for (let i = 0; i < tries; i++) {
    try { return (await client.get(path, { headers: { Accept: 'application/json' } })).data; }
    catch (e) { const s = e?.response?.status; if (s === 429 && i < tries - 1) { await new Promise(r => setTimeout(r, delay)); delay *= 2; continue; } throw e; }
  }
}

function deriveSchoolIdFromOverview(data) { if (data && Array.isArray(data.school_ids) && data.school_ids.length > 0) return data.school_ids[0]; return null; }
function deriveSchoolIdFromPing(data) { const s = data?.gatekeeper_schools || data?.schoolsWithPivot || data?.schools_with_pivot || data?.schools; if (Array.isArray(s) && s.length) return s[0]?.id || s[0]; return null; }
function deriveSchoolId(user) { const s = user?.schoolsWithPivot || user?.schools_with_pivot || user?.schools; if (Array.isArray(s) && s.length) return s[0]?.id || s[0]; return null; }

export default function InterventionsSummary() {
  const [items, setItems] = useState(null);
  const [error, setError] = useState(null);
  const [sinceDays, setSinceDays] = useState(30);
  const [limit, setLimit] = useState(10);
  const [schoolId, setSchoolId] = useState(null);

  useEffect(() => {
    let mounted = true;
    (async () => {
      setError(null);
      setItems(null);
      let schoolId = getCachedSchoolId();
      try {
        if (!schoolId) {
          try { schoolId = deriveSchoolIdFromOverview(await getWithRetry('auth/staff-hub/overview/')); } catch (err) { console.debug('InterventionsSummary: overview failed', err?.response?.status || err?.message || err); }
        }
        if (!schoolId) {
          try { schoolId = deriveSchoolIdFromPing(await getWithRetry('auth/staff-hub/ping/')); } catch (err) { console.debug('InterventionsSummary: ping failed', err?.response?.status || err?.message || err); }
        }
        if (!schoolId) {
          try { schoolId = deriveSchoolId(await getWithRetry('auth/user/')); } catch (err) { console.debug('InterventionsSummary: user failed', err?.response?.status || err?.message || err); }
        }
        if (!schoolId) throw new Error('No assigned school.');
  setCachedSchoolId(schoolId);
  setSchoolId(schoolId);
        const params = new URLSearchParams({ since_days: String(sinceDays), limit: String(limit) }).toString();
        const data = await getWithRetry(`auth/staff-hub/schools/${schoolId}/interventions/summary/?${params}`);
        if (mounted) setItems(Array.isArray(data) ? data : []);
      } catch (e) {
        if (mounted) setError(e?.response?.data?.detail || e?.message || 'Failed to load interventions');
      }
    })();
    return () => { mounted = false; };
  }, [sinceDays, limit]);

  if (error) return <div className="sh-card"><div className="sh-card__header"><h3 className="sh-card__title">Interventions</h3></div><div className="sh-error">{String(error)}</div></div>;
  if (!items) return <div className="sh-card"><div className="sh-card__header"><h3 className="sh-card__title">Interventions</h3></div><div className="sh-card__meta">Loading…</div></div>;

  return (
    <div className="sh-card">
      <div className="sh-card__header">
        <h3 className="sh-card__title">Interventions activity</h3>
        <div style={{display:'flex', gap:8, alignItems:'center'}}>
          <span className="sh-card__meta">{items.length} interventions</span>
          <button
            disabled={!schoolId}
            onClick={async () => {
              if (!schoolId) return;
              try {
                const params = { since_days: sinceDays, limit, export: 'csv' };
                const resp = await client.get(`auth/staff-hub/schools/${schoolId}/interventions/summary/`, { params, responseType: 'blob' });
                const blob = new Blob([resp.data], { type: 'text/csv' });
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a'); a.href = url; a.download = `interventions_summary_school_${schoolId}.csv`;
                document.body.appendChild(a); a.click(); a.remove(); window.URL.revokeObjectURL(url);
              } catch (e) { console.debug('InterventionsSummary download failed:', e?.response?.status || e?.message || e); alert('CSV download failed.'); }
            }}
            className="sh-btn sh-btn--primary"
          >Download CSV</button>
        </div>
      </div>
      <div className="sh-controls">
        <label className="sh-card__meta">Since days:
          <input className="sh-input" type="number" min={1} max={365} value={sinceDays}
                 onChange={(e)=> setSinceDays(Math.max(1, Math.min(365, Number(e.target.value)||30)))} />
        </label>
        <label className="sh-card__meta">Limit:
          <input className="sh-input" type="number" min={1} max={50} value={limit}
                 onChange={(e)=> setLimit(Math.max(1, Math.min(50, Number(e.target.value)||10)))} />
        </label>
      </div>
      {items.length === 0 && <div className="sh-empty">No activity in this period.</div>}
      <div className="sh-card__list">
        {items.map(row => (
          <div key={row.id} className="sh-card__row">
            <div>
              <div style={{fontWeight:600}}>{row.name}</div>
              <div className="sh-card__meta">
                Total {row.total} · SDQ {row.breakdown?.sdq||0} · SCWS {row.breakdown?.scws||0} · Resilience {row.breakdown?.resilience||0} · Feedback {row.breakdown?.feedback||0}
              </div>
            </div>
            <div style={{textAlign:'right'}}>
              <div className="sh-card__meta">Last activity {row.last_activity ? new Date(row.last_activity).toLocaleString() : '—'}</div>
            </div>
          </div>
        ))}
      </div>
    </div>
  );
}
