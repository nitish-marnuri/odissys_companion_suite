import React from 'react';
import { PERMISSIONS } from '../../../../utils/Constants/permissions';
import { Container, Flex, Title } from '@mantine/core';
import OnboardingRequestsCardWithPermission from '../../Utils/OnboardingRequestsCard';
import BackButton from '../../../../utils/BackButton';
import { getAllUserRequests } from '../../../../api/Services/adminService';
import AdminUsersPage from './AdminUsersPage';


function AdminUsersIndexPage() {
  return (
    <Container fluid p={0}>
      <Flex justify={'space-between'}>
        <Title py={15} order={2} mb={10} c={'dark'}>
          User Management
        </Title>
        <BackButton />
      </Flex>
      <OnboardingRequestsCardWithPermission
        requiredPermission={PERMISSIONS.VIEW_USER_REQUESTS}
        entity='User'
        getOnboardingRequests={getAllUserRequests}
      />
      <AdminUsersPage /> 
    </Container>
  );
}

export default AdminUsersIndexPage;
