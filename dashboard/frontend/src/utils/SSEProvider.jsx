import { useEffect } from 'react';
import { userPermissionStore } from '../store/userPermissionStore';
import { getFullUserInfo } from '../api/Services/authService';

export default function SSEProvider() {
  const setPermissions = userPermissionStore((state) => state.setPermissions);

  useEffect(() => {
    const eventSource = new EventSource(
      'http://localhost:8000/api/notifications/events/'
    );

    eventSource.addEventListener('permission-update', async (event) => {
      console.log('Permission update:', event.data);
      const data = await getFullUserInfo();
      setPermissions(data.permissions || []);
    });

    eventSource.addEventListener('notification', (event) => {
      console.log('Notification:', event.data);
      // Optionally update a notifications store or show a toast
    });

    eventSource.onerror = (error) => {
      console.error('SSE error:', error);
      eventSource.close();
    };

    return () => eventSource.close();
  }, [setPermissions]);

  return null; // No UI
}
