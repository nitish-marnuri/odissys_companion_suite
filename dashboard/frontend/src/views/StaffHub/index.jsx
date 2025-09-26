import React from 'react';
import { NavLink, Outlet, useLoaderData } from 'react-router-dom';
import './staff-hub.css';

// Staff Hub unified shell (was Gatekeeper Dashboard). STAFF USERS ONLY.
// Gatekeeper-only modules stay conditionally rendered / nested; GK APIs still protected server-side.
// URL: /staff-hub

const StaffHubIndex = () => {
  // const data = useLoaderData();
  // const isGatekeeper = !!data?.is_gatekeeper;
  return (
    <div className="sh-container">
      <h1 className="sh-page-title">Staff Hub</h1>

      <div className="sh-subnav">
        <NavLink to="/staff-hub/overview" className={({ isActive }) => isActive ? 'active' : undefined}>Overview</NavLink>
        <NavLink to="/staff-hub/participants" className={({ isActive }) => isActive ? 'active' : undefined}>Participants Quick List</NavLink>
        <NavLink to="/staff-hub/flags" className={({ isActive }) => isActive ? 'active' : undefined}>Flagged Students</NavLink>
        <NavLink to="/staff-hub/safeguarding" className={({ isActive }) => isActive ? 'active' : undefined}>Safeguarding</NavLink>
        <NavLink to="/staff-hub/interventions" className={({ isActive }) => isActive ? 'active' : undefined}>Interventions</NavLink>
        <NavLink to="/staff-hub/reports" className={({ isActive }) => isActive ? 'active' : undefined}>Reports</NavLink>
        <NavLink to="/dashboard/scw-analysis" className={({ isActive }) => isActive ? 'active' : undefined}>SCW Analysis</NavLink>
      </div>
      <GatekeeperSection />
      <div style={{ marginTop: '1.5rem' }}>
        <Outlet />
      </div>
    </div>
  );
};

export default StaffHubIndex;

const GatekeeperSection = () => {
  const data = useLoaderData();
  if (!data || data.error) return null;
  if (!data.is_gatekeeper) return null;
  return (
    <div className="sh-gk">
  <NavLink to="/staff-hub/gatekeeper/staff" style={{ textDecoration: 'none' }}>
        <div className="sh-card" style={{ display:'flex', alignItems:'center', justifyContent:'space-between' }}>
          <div>
            <div className="sh-card__title" style={{ fontSize: 18 }}>Gatekeeper Tools</div>
            <div className="sh-card__meta">Manage trusted staff, review audit logs, and configure settings</div>
          </div>
          <span className="sh-btn sh-btn--primary">Open</span>
        </div>
  </NavLink>
    </div>
  );
};
