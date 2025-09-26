import { Container } from '@mantine/core';

import { Outlet } from 'react-router-dom';
import onboardLayout from '../onboard.module.scss';

const OnboardLayout = () => {
  return (
    <Container
      fluid
      className={`${onboardLayout.background} ${onboardLayout.container}`}
    >
      <Outlet />
    </Container>
  );
};

export default OnboardLayout;
