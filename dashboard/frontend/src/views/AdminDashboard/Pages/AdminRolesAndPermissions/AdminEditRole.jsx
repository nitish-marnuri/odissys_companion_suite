import {
  ActionIcon,
  Card,
  Center,
  Container,
  Flex,
  Group,
  Loader,
  Switch,
  Text,
  Title,
} from '@mantine/core';
import classes from './adminRolesAndPermissions.module.css';
import { useEffect, useMemo, useState } from 'react';
import { useLocation } from 'react-router-dom';
import {
  getAllPermissions,
  getAllRoles,
  updatePermissionsForRole,
} from '../../../../api/Services/adminService';
import { showNotification } from '@mantine/notifications';
import { debounce } from 'lodash';
import BackButton from '../../../../utils/BackButton';
import AdminDeleteRole from './AdminDeleteRole';
import AdminEditButton from './AdminEditButton';

export default function AdminEditRole() {
  const [rolePermissions, setRolePermissions] = useState([]);
  const [allPermissions, setAllPermissions] = useState([]);
  const [loading, setLoading] = useState(true);

  const location = useLocation();
  const { id, title } = location.state || {};

  useEffect(() => {
    fetchPermissionsForRole(id);
    fetchAllPermissions();
    setLoading(false);
  }, [id]);

  const fetchPermissionsForRole = async () => {
    try {
      const response = await getAllRoles(id);
      setRolePermissions(response.permissions);
    } catch (error) {
      showNotification({
        title: `Could not fetch Permissions for ${title} role`,
        message: error.error,
      });
      setLoading(false);
    }
  };

  const fetchAllPermissions = async () => {
    try {
      const response = await getAllPermissions();
      setAllPermissions(response.permissions);
    } catch (error) {
      showNotification({
        title: 'Could not fetch permissions',
        message: error.error,
      });
    }
  };

  const debouncedUpdate = useMemo(
    () =>
      debounce(async (updatedPermissions) => {
        try {
          console.log('start');
          await updatePermissionsForRole(id, updatedPermissions);
          showNotification({
            title: 'Permissions Updated',
            message: `Role ${title} permissions updated successfully`,
            color: 'green',
          });
        } catch (error) {
          showNotification({
            title: 'Update failed',
            message: error.error,
            color: 'red',
          });
        }
      }, 1000),
    []
  );

  const handleToggle = (permission) => {
    let updatedPermissions;

    if (rolePermissions.includes(permission)) {
      updatedPermissions = rolePermissions.filter((p) => p !== permission);
    } else {
      updatedPermissions = [...rolePermissions, permission];
    }

    setRolePermissions(updatedPermissions);
    debouncedUpdate(updatedPermissions);
  };

  const items = allPermissions.map((item) => (
    <Group
      justify='space-between'
      className={classes.item}
      wrap='nowrap'
      gap='xl'
      key={item}
    >
      <div>
        <Text>{item}</Text>
        <Text size='xs' c='dimmed'>
          {item}
        </Text>
      </div>
      <Switch
        checked={rolePermissions.includes(item)}
        onChange={() => handleToggle(item)}
        onLabel='ON'
        className={classes.switch}
        offLabel='OFF'
        size='lg'
      />
    </Group>
  ));

  return (
    <Container fluid p={0}>
      <Flex justify={'space-between'}>
        <Group mb={10} gap={'md'}>
          <Title py={15} order={2} c={'dark'}>
            {title}
          </Title>
          <AdminEditButton title={title} id={id} />
          <AdminDeleteRole title={title} id={id} />
        </Group>

        <BackButton />
      </Flex>

      <Card withBorder radius='md' p='xl'>
        {loading ? (
          <Center>
            <Loader type='circle' />
          </Center>
        ) : (
          items
        )}
      </Card>
    </Container>
  );
}
