import { FcConferenceCall, FcGraduationCap, FcPrivacy } from 'react-icons/fc';

export const adminMenus = [
  {
    title: 'Users',
    description: 'View and manage users in the system',
    icon: FcConferenceCall,
    to: 'users',
  },
  {
    title: 'Schools',
    description: 'Details of schools, manage and update',
    icon: FcGraduationCap,
    to: 'schools',
  },
  {
    title: 'Roles & Permissions',
    description: 'Manage user roles and assign permissions',
    icon: FcPrivacy,
    to: 'roles',
  },
];



