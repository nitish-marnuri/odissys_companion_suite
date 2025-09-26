import { Title, Container } from '@mantine/core';
import React from 'react';
import RequestTable from './RequestsTable';

function FilteredRequests() {
  return (
    <Container  fluid p= {0}> 
      <RequestTable /> 
    </Container>
  );
}

export default FilteredRequests;
