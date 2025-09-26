import { apiRequest } from '../client';
import { endpoints } from '../endpoints';

// GET user notifications
const getNotifications = (params = {}) =>
  apiRequest({
    method: 'GET',
    url: endpoints.notifications,
    params,
  });

// POST mark notification read
const markNotificationRead = (id) =>
  apiRequest({
    method: 'POST',
    url: `notifications/${id}/mark-read/`,
  });

export { getNotifications, markNotificationRead };