import {
  Button,
  Card,
  Center,
  Container,
  Flex,
  Loader,
  SimpleGrid,
  Text,
  Title,
  Tooltip,
} from '@mantine/core';

import React, { useEffect, useState } from 'react';
import AdminRoleCard from './AdminRoleCard';
import { getAllRoles } from '../../../../api/Services/adminService';
import { showNotification } from '@mantine/notifications';
import BackButton from '../../../../utils/BackButton';
import { modals } from '@mantine/modals';
import RoleForm from './RoleForm';

function AdminRolesAndPermissions() {
  const [roles, setRoles] = useState([]);
  const [loading, setLoading] = useState(true);


  useEffect(() => {
    fetchAllRoles();
  }, []);

  const fetchAllRoles = async () => {
    try {
      const response = await getAllRoles();
      setRoles(response);
      setLoading(false);
    } catch (error) {
      showNotification({
        title: 'Failed to fetch roles',
        color: 'red',
        message: error.error,
      });
      setLoading(false);
    }
  };


  const editModal = () =>
    modals.open({
      title: `Edit Role`,
      centered: true,
      children: <RoleForm func='Create' />,
      labels: { confirm: 'Delete role', cancel: 'Cancel' },
    });

  return (
    <Container fluid p={0}>
      <Flex justify={'space-between'}>
        <Title py={15} order={2} mb={10} c={'dark'}>
          Roles & Permissions
        </Title>
        <BackButton />
      </Flex>

      <SimpleGrid cols={3} mb={'lg'}>
        {loading ? (
          <Center>
            <Loader c={'blue'} />
          </Center>
        ) : (
          roles.map((item, index) => <AdminRoleCard {...item} key={index} />)
        )}
        <Card display={'block'} shadow='md' withBorder>
          <Button mb={10} onClick={editModal} >Add Role</Button>
          <Text size='sm'>Add new role, if it doesn't exist</Text>
        </Card>
      </SimpleGrid>
    </Container>
  );
}

export default AdminRolesAndPermissions;
