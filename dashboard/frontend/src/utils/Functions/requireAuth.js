import { redirect } from 'react-router-dom';
import { isAuthenticated } from './auth';

export const requireAuth = () => {
  if (!isAuthenticated()) {
    return redirect('/login');
  }
  return null;
};
