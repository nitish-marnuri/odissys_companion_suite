import { Container, SimpleGrid, Title } from '@mantine/core';
import React from 'react';
import AdminFunctionCard from './AdminFunctionCard';

import { adminMenus } from './adminMenus';

function AdminLandingPage() {
  return (
    <Container fluid p={0}>
      <Title py={15} order={2} mb={10} c={'dark'}>
        Admin Dashboard
      </Title>
      <SimpleGrid cols={3} mb={'lg'}>
        {adminMenus.map((item, index) => (
          <AdminFunctionCard {...item} key={index} />
        ))}
      </SimpleGrid>
    </Container>
  );
}

export default AdminLandingPage;
