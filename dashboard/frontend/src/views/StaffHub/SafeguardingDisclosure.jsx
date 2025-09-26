import { useEffect, useState } from 'react';
import { useParams } from 'react-router-dom';
import client from '../../api/client';
import './staff-hub.css';

const meta = { fontSize: 12, color: '#6b7280' };

export default function SafeguardingDisclosure() {
  const { id } = useParams();
  const [item, setItem] = useState(null);
  const [error, setError] = useState(null);

  useEffect(() => {
    let mounted = true;
    (async () => {
      setError(null);
      setItem(null);
      try {
        const res = await client.get(`auth/staff-hub/safeguarding/disclosures/${id}/`, { headers: { Accept: 'application/json' } });
        if (mounted) setItem(res.data);
      } catch (e) {
        if (mounted) setError(e?.response?.data?.detail || e?.message || 'Failed to load disclosure');
      }
    })();
    return () => { mounted = false; }
  }, [id]);

  if (error) return <div className="sh-card" style={{maxWidth:800}}><h3 className="sh-card__title">Safeguarding disclosure</h3><div className="sh-error">{String(error)}</div></div>;
  if (!item) return <div className="sh-card" style={{maxWidth:800}}><h3 className="sh-card__title">Safeguarding disclosure</h3><div className="sh-card__meta">Loading…</div></div>;

  return (
    <div className="sh-card" style={{maxWidth:800}}>
      <h3 style={{marginTop:0}} className="sh-card__title">Safeguarding disclosure</h3>
      <div style={{marginBottom:8}}>
        <div style={{fontWeight:600}}>{item.participant?.name || 'Unknown participant'}</div>
        <div style={meta}>Created {new Date(item.created_at).toLocaleString()} by {item.created_by || 'Unknown'}</div>
      </div>
      <div style={{display:'grid', gap:6}}>
        <Field label="Tell me more" value={item.tell_me_more} />
        <Field label="When happened" value={item.when_happened} />
        <Field label="Where happened" value={item.where_happened} />
        <Field label="Involved person" value={item.involved_person} />
        <Field label="Witnessed" value={item.witnessed} />
        <Field label="Feel safe" value={item.feel_safe} />
      </div>
    </div>
  );
}

function Field({ label, value }) {
  return (
    <div>
  <div className="sh-field__label">{label}</div>
  <div className="sh-field__value">
        {value || '—'}
      </div>
    </div>
  );
}
