import { useEffect, useState } from 'react';
import client from '../../api/client';
import './staff-hub.css';

const SCHOOL_CACHE_KEY = 'staffHub.currentSchoolId';
const getCachedSchoolId = () => { try { return sessionStorage.getItem(SCHOOL_CACHE_KEY); } catch { return null; } };
const setCachedSchoolId = (id) => { try { if (id) sessionStorage.setItem(SCHOOL_CACHE_KEY, String(id)); } catch (err) { console.debug('SafeguardingRecent: sessionStorage set failed:', err?.message || err); } };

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

export default function SafeguardingRecent() {
  const [items, setItems] = useState(null);
  const [error, setError] = useState(null);
  const [sinceDays, setSinceDays] = useState(30);
  const [limit, setLimit] = useState(25);
  const [expanded, setExpanded] = useState({});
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
          catch (err) { console.debug('SafeguardingRecent: overview failed', err?.response?.status || err?.message || err); }
        }
        if (!schoolId) {
          try { schoolId = deriveSchoolIdFromPing(await getWithRetry('auth/staff-hub/ping/')); }
          catch (err) { console.debug('SafeguardingRecent: ping failed', err?.response?.status || err?.message || err); }
        }
        if (!schoolId) {
          try { schoolId = deriveSchoolId(await getWithRetry('auth/user/')); }
          catch (err) { console.debug('SafeguardingRecent: user failed', err?.response?.status || err?.message || err); }
        }
        if (!schoolId) throw new Error('No assigned school.');
  setCachedSchoolId(schoolId);
  setSchoolId(schoolId);
        const params = new URLSearchParams({ since_days: String(sinceDays), limit: String(limit) }).toString();
        const data = await getWithRetry(`auth/staff-hub/schools/${schoolId}/safeguarding/recent/?${params}`);
        if (mounted) setItems(Array.isArray(data) ? data : []);
      } catch (e) {
        if (mounted) setError(e?.response?.data?.detail || e?.message || 'Failed to load safeguarding disclosures');
      }
    })();
    return () => { mounted = false; }
  }, [sinceDays, limit]);

  if (error) return <div className="sh-card"><div className="sh-card__header"><h3 className="sh-card__title">Safeguarding</h3></div><div className="sh-error">{String(error)}</div></div>;
  if (!items) return <div className="sh-card"><div className="sh-card__header"><h3 className="sh-card__title">Safeguarding</h3></div><div className="sh-card__meta">Loading…</div></div>;

  const toggle = (id) => setExpanded((m) => ({ ...m, [id]: !m[id] }));

  return (
    <div className="sh-card">
      <div className="sh-card__header">
        <h3 className="sh-card__title">Recent safeguarding disclosures</h3>
        <div style={{display:'flex', gap:8, alignItems:'center'}}>
          <span className="sh-card__meta">{items.length} in the last period</span>
          <button
            disabled={!schoolId}
            onClick={async () => {
              if (!schoolId) return;
              try {
                const params = { since_days: sinceDays, limit, export: 'csv' };
                const resp = await client.get(`auth/staff-hub/schools/${schoolId}/safeguarding/recent/`, { params, responseType: 'blob' });
                const blob = new Blob([resp.data], { type: 'text/csv' });
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a'); a.href = url; a.download = `safeguarding_recent_school_${schoolId}.csv`;
                document.body.appendChild(a); a.click(); a.remove(); window.URL.revokeObjectURL(url);
              } catch (e) { console.debug('SafeguardingRecent download failed:', e?.response?.status || e?.message || e); alert('CSV download failed.'); }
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
          <input className="sh-input" type="number" min={1} max={200} value={limit}
                 onChange={(e)=> setLimit(Math.max(1, Math.min(200, Number(e.target.value)||25)))} />
        </label>
      </div>
      {items.length === 0 && <div className="sh-empty">No recent disclosures.</div>}
      <div className="sh-card__list">
        {items.map(d => (
          <div key={d.id} style={{padding:'8px 12px', border:'1px solid #e5e7eb', borderRadius:8}}>
            <div style={{display:'flex', alignItems:'center', justifyContent:'space-between'}}>
              <div>
                <div style={{fontWeight:600}}>{d.participant?.name || 'Unknown participant'}</div>
                <div className="sh-card__meta">Created {new Date(d.created_at).toLocaleString()} by {d.created_by || 'Unknown'}</div>
              </div>
              <button onClick={() => toggle(d.id)} className="sh-btn sh-btn--ghost">Open</button>
            </div>
            {expanded[d.id] && (
              <div style={{marginTop:8, background:'#fafafa', padding:8, borderRadius:6}}>
                <div style={{fontWeight:600, marginBottom:4}}>Disclosure details</div>
                <div className="sh-card__meta"><strong>Tell me more:</strong> {d.tell_me_more || '—'}</div>
                <div className="sh-card__meta"><strong>When happened:</strong> {d.when_happened || '—'}</div>
                <div className="sh-card__meta"><strong>Where happened:</strong> {d.where_happened || '—'}</div>
                <div className="sh-card__meta"><strong>Involved person:</strong> {d.involved_person || '—'}</div>
                <div className="sh-card__meta"><strong>Witnessed:</strong> {d.witnessed || '—'}</div>
                <div className="sh-card__meta"><strong>Feel safe:</strong> {d.feel_safe || '—'}</div>
                <div style={{marginTop:6}}>
                  <a href={`/staff-hub/safeguarding/disclosures/${d.id}`} style={{fontSize:12}}>Open details</a>
                </div>
              </div>
            )}
          </div>
        ))}
      </div>
    </div>
  );
}
