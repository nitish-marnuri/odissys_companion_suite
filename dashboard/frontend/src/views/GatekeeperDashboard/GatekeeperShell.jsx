import React from 'react';
import { Outlet, NavLink } from 'react-router-dom';
import '../StaffHub/staff-hub.css';

// Inner Gatekeeper-only shell. Protected by requireGatekeeper loader.
// Provides local navigation for gatekeeper modules.
const GatekeeperShell = () => {
  return (
    <div className="sh-container">
      <header style={{ marginBottom: '1rem' }}>
        <div style={{ display:'flex', alignItems:'center', justifyContent:'space-between' }}>
          <h1 className="sh-page-title">Gatekeeper Tools</h1>
        </div>
        <nav style={{ marginTop: '0.5rem' }}>
          <div className="sh-subnav">
            <NavLink to="staff" className={({ isActive }) => isActive ? 'active' : undefined}>Manage Staff</NavLink>
            <NavLink to="staff/audit-log" className={({ isActive }) => isActive ? 'active' : undefined}>Audit Log</NavLink>
            <NavLink to="/school/user/assign" className={() => undefined}>Change Staff Roles</NavLink>
          </div>
        </nav>
      </header>
      <main>
        <Outlet />
      </main>
    </div>
  );
};

export default GatekeeperShell;
