import { userPermissionStore } from '../../store/userPermissionStore';
import { apiRequest } from '../client';
import { endpoints } from '../endpoints';

const login = (data) => {
  return apiRequest({
    method: 'POST',
    url: endpoints.laravel_login,
    data,
  });
};

const register = (data) => {
  return apiRequest({
    method: 'POST',
    url: endpoints.laravel_register,
    data,
  });
};

const handleForgotPassword = async (data) => {
  return apiRequest({
    method: 'POST',
    url: endpoints.forgotPassword,
    data,
  });
};

const handleResetPassword = async ({ uid, token, data }) => {
  return apiRequest({
    method: 'POST',
    url: `${endpoints.resetPassword}${uid}/${token}/`,
    data,
  });
};

const logout = () => {
  return apiRequest({
    method: 'POST',
    url: endpoints.logout,
    headers: {
      Authorization: `Bearer ${localStorage.getItem('token')}`,
    },
  });
};

const getFullUserInfo = () => {
  return apiRequest({
    method: 'GET',
    url: endpoints.fullUser,
  });
};

const getAndSetCacheUserInfo = async () => {
  const user = await getFullUserInfo();
  const setPermissions = userPermissionStore.getState().setPermissions;
  setPermissions(user.permissions);
  localStorage.setItem('user', JSON.stringify(user));
  return user;
};

const getCachedUser = () => {
  const userStr = localStorage.getItem('user');
  if (!userStr) return null;
  try {
    return JSON.parse(userStr);
  } catch {
    return null;
  }
};

const getAllUsers = () => {
  return apiRequest({
    method: 'GET',
    url: endpoints.allUsers,
  });
};

export {
  login,
  register,
  handleForgotPassword,
  handleResetPassword,
  logout,
  getFullUserInfo,
  getAndSetCacheUserInfo,
  getCachedUser,
  getAllUsers,
};
