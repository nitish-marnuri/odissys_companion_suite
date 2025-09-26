import {
  Card,
  Center,
  Container,
  Flex,
  Loader,
  Title,
  Text,
  Divider,
  Group,
  Button,
  TextInput,
  MantineProvider,
  SimpleGrid,
} from '@mantine/core';
import BackButton from '../../../../utils/BackButton';
import { useEffect, useState } from 'react';
import { showNotification } from '@mantine/notifications';
import {
  approveUserRequest,
  getUserRequest,
  rejectUserRequest,
} from '../../../../api/Services/adminService';
import { useParams } from 'react-router-dom';
import { modals } from '@mantine/modals';
import useCustomNavigation from '../../../../hooks/useCustomNavigation';

function AdminUsersReviewPage() {
  const [userDetails, setUserDetails] = useState({});
  const [loading, setLoading] = useState(true);
  const { id } = useParams();
  const { goTo } = useCustomNavigation();

  const fetchUserDetails = async (id) => {
    try {
      const response = await getUserRequest(id);
      setUserDetails(response);
    } catch (error) {
      showNotification({
        title: 'Failed to fetch user details',
        message: error?.response?.data?.error || '',
      });
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchUserDetails(id);
  }, [id]);

  const disabledInputStyles = (theme) => ({
    input: {
      color: theme.colors.dark[6],
      opacity: 1,
    },
  });

  const confirmAction = async (action, id) => {
    let response;
    try {
      if (action === 'approve') {
        response = await approveUserRequest(id);
      } else {
        response = await rejectUserRequest(id);
      }
      console.log(response);
      showNotification({
        title: `User ${action}ed successfully`,
      });
      goTo({ to: -1 });
    } catch (error) {
      showNotification({
        title: `Failed to ${action} user`,
        message: error?.response?.data?.error,
        color: 'red'
      });
    }
  };

  const openConfirmModal = (action) =>
    modals.openConfirmModal({
      title: action == 'approve' ? 'Approve' : 'Reject',
      centered: true,
      children: (
        <Text size='sm'>Are you sure you want to {action} this user ?</Text>
      ),
      labels: {
        confirm: action == 'approve' ? 'Approve' : 'Reject',
        cancel: 'Cancel',
      },
      confirmProps: action == 'approve' ? { color: 'blue' } : { color: 'red' },
      onCancel: () => console.log('Cancel'),
      onConfirm: () => confirmAction(action, id),
    });

  return (
    <Container fluid p={0}>
      <Flex justify={'space-between'}>
        <Title py={15} order={2} mb={10} c={'dark'}>
          User Request Review
        </Title>
        <BackButton />
      </Flex>
      {loading ? (
        <Center style={{ minHeight: '200px' }}>
          <Loader color='blue' type='dots' />
        </Center>
      ) : (
        <Card shadow='sm' padding='lg' radius='md' withBorder>
          <SimpleGrid cols={2}>
            <TextInput
              label='Id'
              value={userDetails.id}
              disabled
              variant='filled'
              styles={disabledInputStyles}
            />
            <TextInput
              label='Name '
              value={userDetails.forename + ' ' + userDetails.surname}
              disabled
              variant='filled'
              styles={disabledInputStyles}
            />
            <TextInput
              label='Email'
              value={userDetails.email}
              disabled
              variant='filled'
              styles={disabledInputStyles}
            />
            <TextInput
              label='Type'
              value={userDetails.type}
              disabled
              variant='filled'
              styles={disabledInputStyles}
            />
            <TextInput
              label='School'
              value={userDetails.school_name}
              disabled
              variant='filled'
              styles={disabledInputStyles}
            />
            <TextInput
              label='Status'
              value={userDetails.status}
              disabled
              variant='filled'
              styles={disabledInputStyles}
            />
            {userDetails.justification ? (
              <TextInput
                label='Justification'
                value={userDetails.justification}
                disabled
                variant='filled'
                styles={disabledInputStyles}
              />
            ) : null}
          </SimpleGrid>
          <Divider my='sm' />
          {userDetails.status == 'PENDING' ? (
            <Group spacing='md'>
              <Button color='green' onClick={() => openConfirmModal('approve')}>
                Approve
              </Button>
              <Button color='red' onClick={() => openConfirmModal('reject')}>
                Reject
              </Button>
            </Group>
          ) : null}
        </Card>
      )}
    </Container>
  );
}

export default AdminUsersReviewPage;
