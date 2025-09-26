import { Anchor, Breadcrumbs, Container, Title } from '@mantine/core';
import React from 'react';
import { Link, Outlet, useLocation } from 'react-router-dom';

function AdminLayout() {
  const location = useLocation();
  const pathnames = location.pathname.split('/').filter((x) => x);

  
  const items = pathnames.map((value, index) => {
    const to = `/${pathnames.slice(0, index + 1).join('/')}`;
   
    const title = value.charAt(0).toUpperCase() + value.slice(1);
    return (
      <Anchor component={Link} to={to} key={to}>
        {title}
      </Anchor>
    );
  });

  return (
    <Container fluid p={20}>
      <Breadcrumbs separator='/'>{items}</Breadcrumbs>
      <Outlet />
    </Container>
  );
}

export default AdminLayout;
