import React from 'react';

import Login from './Components/LogIn';

import AuthLayout from './Components/AuthLayout';
import ForgotPassword from './Components/ForgotPassword';
import ResetPassword from './Components/CompleteRegistration';
import SignUp from './Components/SignUp';
import AwaitApproval from './Components/AwaitApproval';
import CompleteRegistration from './Components/CompleteRegistration';


export const AuthRoutes = {
  path: '/',
  element: React.createElement(AuthLayout),
  children: [
    {
      path: 'login',
      element: React.createElement(Login),
    },
    {
      path: 'forgot-password',
      element: React.createElement(ForgotPassword),
    },
    {
      path: 'complete-registration/:token',
      element: React.createElement(CompleteRegistration),
    },
    {
      path: 'Sign-up',
      element: React.createElement(SignUp),
    },
    {
      path: 'await-approval',
      element: React.createElement(AwaitApproval),
    },
  ],
};
