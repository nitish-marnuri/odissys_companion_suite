import React, { useState, useEffect } from 'react';
import PropTypes from 'prop-types';
import { AppShell, Flex, Group, Loader, Text } from '@mantine/core';
import { TbLayoutSidebarLeftExpandFilled } from 'react-icons/tb';
import { VscSignOut } from 'react-icons/vsc';
import layout from '../../styles/layout.module.scss';
import useCustomNavigation from '../../../hooks/useCustomNavigation';
import { getCachedUser } from '../../../api/Services/authService';

const AppHeader = ({ open, toggle }) => {
  const { signOutAndRedirect } = useCustomNavigation();
  const [loading, setLoading] = useState(false);
  const [user, setUser] = useState(null);

  useEffect(() => {
    const cachedUser = getCachedUser();
    setUser(cachedUser);
  }, []);

  const handleSignOut = async () => {
    try {
      setLoading(true);
      await signOutAndRedirect();
    } finally {
      setLoading(false);
    }
  };

  return (
    <AppShell.Header px='sm' className={layout.header}>
      <Flex mih='100%' justify='space-between' align='center'>
        <TbLayoutSidebarLeftExpandFilled
          data-open={!open}
          className={layout.icon}
          size={32}
          onClick={toggle}
        />
        <Group spacing='md'>
          {user && (
            <Text fw={700} size='md'>
              Hello{' '}
              <Text component='span' c='#3b4a6b' fw={700}>
                {user.forename}
              </Text>
            </Text>
          )}
          {loading ? (
            <Loader size='sm' />
          ) : (
            <VscSignOut
              style={{ cursor: 'pointer' }}
              onClick={handleSignOut}
              size={32}
            />
          )}
        </Group>
      </Flex>
    </AppShell.Header>
  );
};

AppHeader.propTypes = {
  open: PropTypes.bool.isRequired,
  toggle: PropTypes.func.isRequired,
};

export default AppHeader;