import React from 'react';
import OnboardLayout from './Components/OnboardLayout';
import OnboardCreate from './Components/OnboardCreate';
import BulkParticipantsUpload from './Components/BulkParticipantsUpload';
import School from './Components/School';
import OnboardParticipants from './Components/OnboardParticipants';
import AssignSchoolUserRole from './Components/AssignSchoolUserRole';

export const OnboardRoutes = {
  path: 'school',
  element: React.createElement(OnboardLayout),
  children: [
    {
      index: true,
      element: React.createElement(School),
    },
    {
      path: 'create',
      element: React.createElement(OnboardCreate),
    },
    {
      path: 'participants',
      element: React.createElement(OnboardParticipants), 
    },
    {
      path: 'participants/bulk',
      element: React.createElement(BulkParticipantsUpload),
    },
    { 
      path: 'user/assign', 
      element: React.createElement(AssignSchoolUserRole) 
    },
  ],
};