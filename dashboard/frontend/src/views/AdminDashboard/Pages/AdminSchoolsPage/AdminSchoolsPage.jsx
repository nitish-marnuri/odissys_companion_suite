import React from 'react';
import { PERMISSIONS } from '../../../../utils/Constants/permissions';
import { getOnboardingRequests } from '../../../../api/Services/schoolService';
import { Container, Flex, Title } from '@mantine/core';
import OnboardingRequestsCardWithPermission from '../../Utils/OnboardingRequestsCard';
import BackButton from '../../../../utils/BackButton';

function AdminSchoolsPage() {
  return (
    <Container fluid p={0}>
      <Flex justify={'space-between'}>
        <Title py={15} order={2} mb={10} c={'dark'}>
          School Management 
        </Title>
        <BackButton />
      </Flex>
      <OnboardingRequestsCardWithPermission
        requiredPermission={PERMISSIONS.CAN_VIEW_REQUESTS}
        entity='School'
        getOnboardingRequests={getOnboardingRequests}
      />
    </Container>
  );
}

export default AdminSchoolsPage;
