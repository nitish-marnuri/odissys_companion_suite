import api from '../client';
import { redirect } from 'react-router-dom';
import { hubPing } from './ping';

export async function hubOverview() {
  try {
    const res = await api.get('auth/staff-hub/overview/');
    return res.data;
  } catch (e) {
    const status = e?.response?.status;
    if (status === 401) {
      // Double-check session is truly invalid before forcing a logout.
      try {
        await hubPing();
        // Session appears valid; treat as a transient API error instead of logging out.
        return { error: true, message: 'Overview unauthorized (transient). Please refresh.' };
      } catch (e) {
        console.log(e)
        return redirect('/login');
      }
    }
    if (status === 403) return redirect('/home');
    // Fall back to error boundary-friendly payload
    return { error: true, message: 'Failed to load overview' };
  }
}
