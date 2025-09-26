import React from 'react';
import { useLoaderData } from 'react-router-dom';
import './staff-hub.css';

const StatCard = ({ label, value }) => (
  <div className="sh-stat">
    <div className="sh-stat__label">{label}</div>
    <div className="sh-stat__value">{value}</div>
  </div>
);

export default function StaffHubOverview() {
  const data = useLoaderData();
  const q = data?.questionnaires_last_30_days || { sdq: 0, scws: 0, resilience: 0, feedback: 0, total: 0 };
  const top = data?.top_interventions || [];

  return (
    <div className="sh-container">
      <div className="sh-grid-5">
        <StatCard label="Participants" value={data?.participants_count ?? 0} />
        <StatCard label="SDQ (30d)" value={q.sdq} />
        <StatCard label="SCWS (30d)" value={q.scws} />
        <StatCard label="Resilience (30d)" value={q.resilience} />
        <StatCard label="Feedback (30d)" value={q.feedback} />
      </div>

      <div style={{ marginTop: 24 }}>
        <h2 style={{ fontSize: '1.2rem', marginBottom: 8 }}>Top interventions (30 days)</h2>
        {top.length === 0 ? (
          <div className="sh-empty">No recent intervention activity.</div>
        ) : (
          <ul style={{ listStyle: 'disc', paddingLeft: 18 }}>
            {top.map((t) => (
              <li key={t.id}>
                <span style={{ color: '#111827', background: '#d1d5db', padding: '2px 6px', borderRadius: 6, marginRight: 8 }}>
                  {t.count}
                </span>
                <span>{t.name}</span>
              </li>
            ))}
          </ul>
        )}
      </div>
    </div>
  );
}
