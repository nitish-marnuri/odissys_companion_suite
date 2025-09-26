import React from 'react';
import PropTypes from 'prop-types';
import { AppShell, Center, Flex, Image, Title } from '@mantine/core';
import { TbLayoutSidebarLeftExpandFilled } from 'react-icons/tb';

import layout from '../../styles/layout.module.scss';

import NavLinks from './NavLinks';

const Navbar = ({ toggle, open }) => {
  return (
    <AppShell.Navbar px='sm' className={layout.navbar}>
      <AppShell.Section h={55}>
        <Flex align='center' mih='100%' gap='md' justify='center'>
          <Title order={1}>Odyssis</Title>
          <Center hiddenFrom='xs' inline style={{ marginLeft: 'auto' }}>
            <TbLayoutSidebarLeftExpandFilled
              data-open={!open}
              className={layout.icon}
              size={32}
              onClick={toggle}
            />
          </Center>
        </Flex>
      </AppShell.Section>
      <NavLinks />
      <AppShell.Section h={45}></AppShell.Section>
    </AppShell.Navbar>
  );
};

Navbar.propTypes = {
  open: PropTypes.bool.isRequired,
  toggle: PropTypes.func.isRequired,
};

export default Navbar;
