export const endpoints = {
  BASE_URL: import.meta.env.VITE_API_URL || 'http://localhost:8000/api/',
  login: 'auth/login/',
  register: 'auth/register/',
  forgotPassword: 'auth/forgot/',
  resetPassword: 'auth/password-reset/',
  fullUser: 'auth/user/',
  allUsers: 'auth/users/all/',

  schoolOnboarding: 'school/onboarding/create/',
  schoolOnboardingRequests: 'school/onboarding/list/',
  schoolOnboardingBase: 'school/onboarding',
  participantUploadExcel: 'school/participants/upload-excel/',
  getAllSchools: 'school/',
  schoolUserUpdate: "school/school-users/update/",
  schoolUsersBySchool: (schoolId) => `school/school-users/${schoolId}/`,

  modelMetrics: 'auth/model/metrics/', // New endpoint for predictive model
  laravel_login: 'auth/laravel-login/',
  logout: 'auth/logout/',
  laravel_forgot: 'forgot-password-laravel',
  laravel_reset: 'reset-password-laravel',
  notifications: 'notifications/list/',
  laravel_register: 'auth/laravel-register/',

  // Roles and Permissions Endpoints
  allPermissions: 'auth/permissions/',
  allRoles: 'auth/roles/',
  addPermissions: (roleId) => `auth/roles/${roleId}/permissions/`,
  allUsersByRole:'auth/users/',
  permissionsSSE: '/notifications/events/permissions/',
  createRole: 'admin/roles/',
  changeEntireRole: (roleId) => `admin/roles/${roleId}/`,
  changePartialRole: (roleId) => `admin/roles/${roleId}/`,
  deleteRole: (roleId) => `admin/roles/${roleId}/`,
  getRole: (roleId) => `admin/roles/${roleId}/`,

  // user onboarding requests endpoints
  userRequest: '/admin/user-requests/', // both get and put
  getUserRequest: (id) => `/admin/user-requests/${id}/`,
  updateUserRequest: (id) => `/admin/user-requests/${id}/`,
  approveRequest: (id) => `/admin/user-requests/${id}/approve_request/`,
  resendInvite: (id) => `/admin/user-requests/${id}/resend_invite/`,
  tempSchool: 'http://localhost:80/api/schools/',
  deleteUserRequest: (id) => `/admin/user-requests/${id}/`,
  rejectRequest: (id) => `/admin/user-requests/${id}/reject_request/`,
  completeRegistration: '/admin/user-requests/complete_registration/',
  scwAnalysis:'analytics/scws/stats/'
};
