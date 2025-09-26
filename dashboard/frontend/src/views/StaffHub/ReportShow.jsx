import { useEffect, useState } from 'react';
import { useParams } from 'react-router-dom';
import client from '../../api/client';
import './staff-hub.css';

export default function ReportShow() {
  const { id } = useParams();
  const [item, setItem] = useState(null);
  const [error, setError] = useState(null);

  useEffect(() => {
    let mounted = true;
    (async () => {
      setError(null); setItem(null);
      try {
        const res = await client.get(`auth/staff-hub/reports/${id}/`, { headers: { Accept: 'application/json' } });
        if (mounted) setItem(res.data);
      } catch (e) {
        if (mounted) setError(e?.response?.data?.detail || e?.message || 'Failed to load report');
      }
    })();
    return () => { mounted = false; };
  }, [id]);

  if (error) return <div className="sh-card" style={{maxWidth:800}}><h3 className="sh-card__title">Report</h3><div className="sh-error">{String(error)}</div></div>;
  if (!item) return <div className="sh-card" style={{maxWidth:800}}><h3 className="sh-card__title">Report</h3><div className="sh-card__meta">Loading…</div></div>;

  return (
    <div className="sh-card" style={{maxWidth:800}}>
      <h3 style={{marginTop:0}} className="sh-card__title">Report</h3>
      <div style={{marginBottom:8}}>
        <div style={{fontWeight:600}}>{item.participant?.name || 'Unknown participant'}</div>
        <div className="sh-card__meta">Period {item.period_from} → {item.period_to} · Created {new Date(item.created_at).toLocaleString()} by {item.created_by || 'Unknown'}</div>
      </div>
      <div style={{display:'grid', gap:6}}>
        <div>
          <div className="sh-field__label">Comments</div>
          <div className="sh-field__value">
            {item.comments || '—'}
          </div>
        </div>
      </div>
    </div>
  );
}
