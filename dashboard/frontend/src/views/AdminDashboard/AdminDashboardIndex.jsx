import React from 'react';
import AdminLayout from './Pages/Layout/AdminLayout';
import AdminDashboard from './Pages/AllRequests/AdminDashboard';
import AdminLandingPage from './Pages/AdminLandingPage/AdminLandingPage';
import FilteredRequests from './Pages/FilteredRequests/FilteredRequests';
import { requireAdmin } from '../../utils/Functions/requireAdmin';
import AdminReviewPage from './Pages/FilteredRequests/AdminReviewPage';
import AdminRolesAndPermissions from './Pages/AdminRolesAndPermissions/AdminRolesAndPermissions';
import AdminSchoolsPage from './Pages/AdminSchoolsPage/AdminSchoolsPage';
import AdminEditRole from './Pages/AdminRolesAndPermissions/AdminEditRole';
import AdminErrorBoundary from '../../utils/AdminErrorBoundary';
import AdminUsersIndexPage from './Pages/AdminUsersPage/AdminUsersIndexPage';
import UserRequestTable from './Pages/AdminUsersPage/UsersRequestTable';
import AdminUsersReviewPage from './Pages/AdminUsersPage/AdminUsersReviewPage';

export const AdminDashboardRoutes = {
  path: '/admin',
  loader: requireAdmin,
  errorElement: React.createElement(AdminErrorBoundary),
  element: React.createElement(AdminLayout),
  children: [
    {
      index: true,
      path: '',
      element: React.createElement(AdminLandingPage),
    },
    {
      path: 'all',
      element: React.createElement(AdminDashboard),
    },

    // users
    {
      path: 'users',
      element: React.createElement(AdminUsersIndexPage),
    },
    {
      path: 'users/:status',
      element: React.createElement(UserRequestTable),
    },

    {
      path: 'users/:status/:id',
      element: React.createElement(AdminUsersReviewPage),
    },

    // schools
    {
      path: 'schools',
      element: React.createElement(AdminSchoolsPage),
    },
    {
      path: 'schools/:status',
      element: React.createElement(FilteredRequests),
    },
    {
      path: 'schools/:status/:id',
      element: React.createElement(AdminReviewPage),
    },

    // roles
    {
      path: 'roles',
      element: React.createElement(AdminRolesAndPermissions),
    },
    {
      path: 'roles/:roleId',
      element: React.createElement(AdminEditRole),
    },
  ],
};
