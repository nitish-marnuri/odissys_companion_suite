import { MdOutlineNotificationsNone } from 'react-icons/md';
import {
  FcBarChart,
  FcConferenceCall,
  FcDataProtection,
  FcServices,
} from 'react-icons/fc';


const links = [
  {
    label: 'Dashboard',
    icon: FcBarChart,
    to: 'dashboard',
  },
  {
    label: 'School',
    icon: FcConferenceCall,
    to: 'school',
  },
  {
    label: 'Notifications',
    icon: MdOutlineNotificationsNone,
    to: 'notifications',
  },
  {
    label: 'Staff Hub',
    icon: FcServices,
    to: 'staff-hub',
  },
  {
    label: 'Admin',
    icon: FcDataProtection,
    to: 'admin',
    adminOnly: true,
  },
];

export { links };
