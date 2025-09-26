import { useEffect, useState } from 'react';
import client from '../../api/client';
import { endpoints } from '../../api/endpoints';
import './staff-hub.css';

const SCHOOL_CACHE_KEY = 'staffHub.currentSchoolId';
const getCachedSchoolId = () => {
  try { return sessionStorage.getItem(SCHOOL_CACHE_KEY); } catch { return null; }
}
const setCachedSchoolId = (id) => {
  try { if (id) sessionStorage.setItem(SCHOOL_CACHE_KEY, String(id)); } catch (err) {
    console.debug('FlaggedStudents: sessionStorage set failed:', err?.message || err);
  }
}

async function getWithRetry(path, tries = 2) {
  let delay = 250;
  for (let i = 0; i < tries; i++) {
    try { return (await client.get(path, { headers: { Accept: 'application/json' } })).data; }
    catch (e) {
      const s = e?.response?.status;
      if (s === 429 && i < tries - 1) { await new Promise(r => setTimeout(r, delay)); delay *= 2; continue; }
      throw e;
    }
  }
}

function deriveSchoolIdFromOverview(data) {
  if (data && Array.isArray(data.school_ids) && data.school_ids.length > 0) return data.school_ids[0];
  return null;
}
function deriveSchoolIdFromPing(data) {
  const s = data?.gatekeeper_schools || data?.schoolsWithPivot || data?.schools_with_pivot || data?.schools;
  if (Array.isArray(s) && s.length) return s[0]?.id || s[0];
  return null;
}
function deriveSchoolId(user) {
  const s = user?.schoolsWithPivot || user?.schools_with_pivot || user?.schools;
  if (Array.isArray(s) && s.length) return s[0]?.id || s[0];
  return null;
}

export default function FlaggedStudents() {
  const [items, setItems] = useState(null);
  const [error, setError] = useState(null);
  const [schoolId, setSchoolId] = useState(null);

  useEffect(() => {
    let mounted = true;
    (async () => {
      setError(null);
      setItems(null);
      let schoolId = getCachedSchoolId();
      try {
        if (!schoolId) {
          try { schoolId = deriveSchoolIdFromOverview(await getWithRetry('auth/staff-hub/overview/')); }
          catch (err) { console.debug('FlaggedStudents: overview failed', err?.response?.status || err?.message || err); }
        }
        if (!schoolId) {
          try { schoolId = deriveSchoolIdFromPing(await getWithRetry('auth/staff-hub/ping/')); }
          catch (err) { console.debug('FlaggedStudents: ping failed', err?.response?.status || err?.message || err); }
        }
        if (!schoolId) {
          try { schoolId = deriveSchoolId(await getWithRetry(endpoints.fullUser)); }
          catch (err) { console.debug('FlaggedStudents: user failed', err?.response?.status || err?.message || err); }
        }
        if (!schoolId) throw new Error('No assigned school.');
  setCachedSchoolId(schoolId);
  setSchoolId(schoolId);
        const data = await getWithRetry(`auth/staff-hub/schools/${schoolId}/participants/flags/`);
        if (mounted) setItems(Array.isArray(data) ? data : []);
      } catch (e) {
        if (mounted) setError(e?.response?.data?.detail || e?.message || 'Failed to load flagged students');
      }
    })();
    return () => { mounted = false; }
  }, []);

  if (error) return <div className="sh-card"><div className="sh-card__header"><h3 className="sh-card__title">Flagged students</h3></div><div className="sh-error">{String(error)}</div></div>;
  if (!items) return <div className="sh-card"><div className="sh-card__header"><h3 className="sh-card__title">Flagged students</h3></div><div className="sh-card__meta">Loading…</div></div>;

  return (
    <div className="sh-card">
      <div className="sh-card__header">
        <h3 className="sh-card__title">Flagged students</h3>
        <div style={{display:'flex', alignItems:'center', gap:8}}>
          <span className="sh-card__meta">{items.length} flagged</span>
          <button
            disabled={!schoolId}
            onClick={async () => {
              try {
                const resp = await client.get(`auth/staff-hub/schools/${schoolId}/participants/flags/`, { params: { export: 'csv' }, responseType: 'blob' });
                const blob = new Blob([resp.data], { type: 'text/csv' });
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url; a.download = `flagged_students_school_${schoolId}.csv`;
                document.body.appendChild(a); a.click(); a.remove(); window.URL.revokeObjectURL(url);
              } catch (e) { console.debug('FlaggedStudents download failed:', e?.response?.status || e?.message || e); alert('CSV download failed.'); }
            }}
            className="sh-btn sh-btn--primary"
          >Download CSV</button>
        </div>
      </div>
      {items.length === 0 && <div className="sh-empty">No flags at the moment.</div>}
      <div className="sh-card__list">
        {items.map(p => (
          <div key={p.id} className="sh-card__row">
            <div>
              <div style={{fontWeight:600}}>{p.name}</div>
              <div style={{fontSize:12, color:'#6b7280'}}>
                {Array.isArray(p.reasons) && p.reasons.slice(0,3).map(r => r.label).join(' · ')}
              </div>
            </div>
            <span className={`sh-badge ${p.level==='red'?'sh-badge--red':p.level==='amber'?'sh-badge--amber':'sh-badge--green'}`}>{p.level}</span>
          </div>
        ))}
      </div>
    </div>
  );
}
// good day