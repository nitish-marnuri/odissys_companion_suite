import { createElement } from 'react';
import { redirect } from 'react-router-dom';

import { requireAuth } from '../utils/Functions/requireAuth';

import AppLayout from '../Layout/AppLayout';
import DashboardIndex from '../views/Dashboard/DashboardIndex';
import SettingsIndex from '../views/Settings/SettingsIndex';
import NotificationsIndex from '../views/Notifications/NotificationsIndex';
import { OnboardRoutes } from '../views/Onboard/OnboardIndex';

import HomeIndex from '../views/Home/HomeIndex';
import { AuthRoutes } from '../views/Auth/AuthIndex';
import AdminDashboard from '../views/AdminDashboard/Pages/AllRequests/AdminDashboard';

import ModelDashboard from '../views/ModelDashboard/ModelDashboardIndex';

import StaffList from '../views/GatekeeperDashboard/Staff/StaffList';
import StaffAuditLog from '../views/GatekeeperDashboard/Staff/StaffAuditLog';
import StaffHubIndex from '../views/StaffHub';
import StaffHubOverview from '../views/StaffHub/Overview';
import { hubOverview } from '../api/StaffHub/overview';
import { requireStaffHub } from '../utils/Functions/requireStaffHub';
import GatekeeperShell from '../views/GatekeeperDashboard/GatekeeperShell';
import { requireGatekeeper } from '../utils/Functions/requireGatekeeper';

import { AdminDashboardRoutes } from '../views/AdminDashboard/AdminDashboardIndex';

import ErrorPage from '../views/Error/ErrorPage';
import { errorPageInfo } from '../views/Error/ErrorPagesInfo';
import ScwAnalyticsDashboard from '../views/ScwAnalysis/ScwAnalyticsDashboard';
import ParticipantsQuickList from '../views/StaffHub/ParticipantsQuickList.jsx';
import FlaggedStudents from '../views/StaffHub/FlaggedStudents.jsx';
import SafeguardingRecent from '../views/StaffHub/SafeguardingRecent.jsx';
import SafeguardingDisclosure from '../views/StaffHub/SafeguardingDisclosure.jsx';
import InterventionsSummary from '../views/StaffHub/InterventionsSummary.jsx';
import ReportsRecent from '../views/StaffHub/ReportsRecent.jsx';
import ReportShow from '../views/StaffHub/ReportShow.jsx';

export const routes = [
  AuthRoutes,
  {
    path: '/',
    loader: requireAuth,
    element: createElement(AppLayout),
    children: [
      {
        index: true,
        loader: async () => redirect('/home'),
      },
      {
        path: 'home',
        element: createElement(HomeIndex),
      },
      {
        path: 'settings',
        element: createElement(SettingsIndex),
      },
      {
        path: 'notifications',
        element: createElement(NotificationsIndex),
      },
      {
        path: 'dashboard',
        element: createElement(DashboardIndex),
      },
      {
        path: 'predictive-model',
        element: createElement(ModelDashboard),
      },
      {
        path: 'dashboard/scw-analysis',
        element: createElement(ScwAnalyticsDashboard),
      },

  // New unified Staff Hub shell (STAFF ONLY)
      {
        path: 'staff-hub',
        loader: requireStaffHub,
        element: createElement(StaffHubIndex),
        children: [
          { index: true, loader: async () => redirect('overview') },
          { path: 'overview', loader: hubOverview, element: createElement(StaffHubOverview) },
          { path: 'participants', element: createElement(ParticipantsQuickList) },
          { path: 'flags', element: createElement(FlaggedStudents) },
          { path: 'safeguarding', element: createElement(SafeguardingRecent) },
          { path: 'safeguarding/disclosures/:id', element: createElement(SafeguardingDisclosure) },
          { path: 'interventions', element: createElement(InterventionsSummary) },
          { path: 'reports', element: createElement(ReportsRecent) },
          { path: 'reports/:id', element: createElement(ReportShow) },
        ],
      },
      // Nested Gatekeeper-only shell under staff-hub/gatekeeper
      {
        path: 'staff-hub/gatekeeper',
        loader: requireGatekeeper,
        element: createElement(GatekeeperShell),
        children: [
          { index: true, loader: async () => redirect('staff') },
          { path: 'staff', element: createElement(StaffList) },
          { path: 'staff/audit-log', element: createElement(StaffAuditLog) },
        ],
      },
      // Redirect old direct feature paths to nested structure
  // removed overview redirect; gatekeeper now defaults to staff
      {
        path: 'staff-hub/staff',
        loader: async () => redirect('/staff-hub/gatekeeper/staff'),
      },
      {
        path: 'staff-hub/staff/audit-log',
        loader: async () => redirect('/staff-hub/gatekeeper/staff/audit-log'),
      },
      // Gatekeeper legacy paths redirect to new Staff Hub
      {
        path: 'gatekeeper/dashboard',
        loader: async () => redirect('/staff-hub/gatekeeper/staff'),
      },
      {
        path: '*',
        element: createElement(ErrorPage, { ...errorPageInfo[404] }),
      },
      {
        path: 'error/500',
        element: createElement(ErrorPage, { ...errorPageInfo[500] }),
      },
      OnboardRoutes,
      AdminDashboardRoutes,
    ],
  },
];
