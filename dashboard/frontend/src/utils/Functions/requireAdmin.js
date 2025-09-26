import { redirect } from 'react-router-dom';
import { isAuthenticated } from './auth';
import { getCachedUser } from '../../api/Services/authService';

export const requireAdmin = () => {
  if (!isAuthenticated()) {
    return redirect('/login');
  }

  const user = getCachedUser();

  if (!user) {
    // If no cached user, just redirect to login instead of API call
    return redirect('/login');
  }

  if (user.type !== 'admin') {
    throw new Response('Forbidden', {status: 403})
  }

  return null;
};