import { useCallback } from 'react';
import { useNavigate } from 'react-router-dom';

import { logout } from '../api/Services/authService';

const useCustomNavigation = () => {
  const navigate = useNavigate();

  const goTo = useCallback(
    (options) => {
      const { to, replace = false, state = {} } = options;
      navigate(to, { replace, state });
    },
    [navigate]
  );

  const goBack = useCallback(() => {
    navigate(-1);
  }, [navigate]);

  const replaceCurrent = useCallback(
    (to) => {
      navigate(to, { replace: true });
    },
    [navigate]
  );

  const signOutAndRedirect = useCallback(async () => {
    await logout();
    localStorage.removeItem('token');
    localStorage.removeItem('user');
    console.log('removed');
    navigate('/login', { replace: true });
  }, [navigate]);

  return {
    goTo,
    goBack,
    replaceCurrent,
    signOutAndRedirect,
  };
};

export default useCustomNavigation;
