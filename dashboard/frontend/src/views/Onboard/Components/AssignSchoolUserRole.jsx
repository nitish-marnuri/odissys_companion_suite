import React, { useState, useEffect } from 'react';
import {
  Container,
  Paper,
  Title,
  Select,
  Button,
  Group,
  Loader,
  Center,
  Text,
} from '@mantine/core';
import { showNotification } from '@mantine/notifications';
import { modals } from '@mantine/modals';
import {
  getAllSchools,
  updateSchoolUserRole,
  getUsersBySchool,
} from '../../../api/Services/schoolService';
import { getFullUserInfo } from '../../../api/Services/authService';
import useCustomNavigation from '../../../hooks/useCustomNavigation';
import './AssignSchoolUserRole.css';

const AssignSchoolUserRole = () => {
  const { goTo } = useCustomNavigation();

  const [schools, setSchools] = useState([]);
  const [users, setUsers] = useState([]);
  const [selectedSchool, setSelectedSchool] = useState(null);
  const [selectedUser, setSelectedUser] = useState(null);
  const [selectedRole, setSelectedRole] = useState(null);
  const [loadingSchools, setLoadingSchools] = useState(true);
  const [loadingUsers, setLoadingUsers] = useState(false);
  const [checkingUser, setCheckingUser] = useState(true);
  const [submitting, setSubmitting] = useState(false);
  const [user, setUser] = useState(null);
  const [noUsersError, setNoUsersError] = useState(false);
  const [roleError, setRoleError] = useState('');

  const roles = [
    { label: 'Gatekeeper', value: 'gatekeeper' },
    { label: 'Designated Safeguarding Lead', value: 'dsl' },
    { label: 'Staff', value: 'staff' },
  ];

  // Fetch schools
  useEffect(() => {
    const fetchSchools = async () => {
      try {
        const currentUser = await getFullUserInfo();
        setUser(currentUser);

        if (currentUser.type === 'admin') {
          const res = await getAllSchools();
          setSchools(res.map((s) => ({ label: s.name, value: String(s.id) })));
        } else {
          const gatekeeperSchools = (currentUser.schools || []).filter(
            (s) => s.is_gatekeeper
          );
          setSchools(
            gatekeeperSchools.map((s) => ({
              label: s.name,
              value: String(s.school_id),
            }))
          );
        }
      } catch (err) {
        console.error('Error fetching schools:', err);
        showNotification({
          title: 'Error',
          message: 'Failed to load schools list',
          color: 'red',
        });
      } finally {
        setLoadingSchools(false);
        setCheckingUser(false);
      }
    };

    fetchSchools();
  }, []);

  // Fetch users when school changes
  useEffect(() => {
    const fetchUsersForSchool = async () => {
      setUsers([]);
      setSelectedUser(null);
      setSelectedRole(null);
      setNoUsersError(false);
      setRoleError('');

      if (!selectedSchool) return;

      setLoadingUsers(true);
      try {
        const data = await getUsersBySchool(selectedSchool);

        if (!data || data.length === 0) {
          setNoUsersError(true);
          setUsers([]);
        } else {
          setUsers(
            data.map((u) => ({
              label: `${u.forename} ${u.surname} (${u.email})`,
              value: String(u.user_id),
            }))
          );
        }
      } catch (err) {
        console.error('Fetch school users error:', err);
        showNotification({
          title: 'Error',
          message: err.message || 'Failed to load users for selected school',
          color: 'red',
        });
      } finally {
        setLoadingUsers(false);
      }
    };

    fetchUsersForSchool();
  }, [selectedSchool]);

  const handleSubmit = async () => {
    setRoleError('');
    if (!selectedSchool || !selectedUser || !selectedRole) {
      showNotification({
        title: 'Validation Error',
        message: 'Please select school, user, and role',
        color: 'red',
      });
      return;
    }

    if (selectedUser === String(user.id)) {
      showNotification({
        title: 'Action Not Allowed',
        message: 'You cannot update your own role.',
        color: 'red',
      });
      return;
    }

    modals.openConfirmModal({
      title: 'Confirm Role Update',
      centered: true,
      children: (
        <Text size="sm">
          Are you sure you want to update this user’s role in the selected
          school?
        </Text>
      ),
      labels: { confirm: 'Confirm', cancel: 'Cancel' },
      confirmProps: { color: 'blue' },
      onConfirm: async () => {
        setSubmitting(true);
        try {
          const rolePayload = {
            is_gatekeeper: selectedRole === 'gatekeeper',
            is_dsl: selectedRole === 'dsl',
          };

          await updateSchoolUserRole({
            user_id: selectedUser,
            school_id: selectedSchool,
            ...rolePayload,
          });

          showNotification({
            title: 'Success',
            message: 'User role updated successfully!',
            color: 'green',
          });
          goTo({ to: '/school' });
        } catch (err) {
          console.error('Update error:', err);

          let errorMessage = 'Failed to update user role';
          if (err.response && err.response.data && err.response.data.error) {
            errorMessage = err.response.data.error;
          } else if (err.message) {
            errorMessage = err.message;
          }

          setRoleError(errorMessage);

          showNotification({
            title: 'Error',
            message: errorMessage,
            color: 'red',
          });
        } finally {
          setSubmitting(false);
        }
      },
    });
  };

  if (checkingUser || loadingSchools) {
    return (
      <Center className="fullPageLoader">
        <Loader size="xl" variant="dots" />
      </Center>
    );
  }

  if (user && schools.length === 0) {
    return (
      <Container>
        <Title className="mbMd">Assign User to School</Title>
        <p className="errorText">
          You are not part of any school with gatekeeper access. Get assigned to
          a school to manage users.
        </p>
      </Container>
    );
  }

  return (
    <Container>
      <Title className="mbLg">Change School User Role</Title>
      <Paper className="paperContainer" withBorder shadow="md" radius="md">
        <Select
          label="Select School"
          placeholder="Choose a school"
          data={schools}
          value={selectedSchool}
          onChange={setSelectedSchool}
          required
          disabled={loadingSchools}
        />

        {loadingUsers && selectedSchool && (
          <Center className="mtMd">
            <Loader size="sm" variant="dots" />
          </Center>
        )}

        {noUsersError && (
          <Text className="errorText">
            Selected school has no users assigned.
          </Text>
        )}

        {!loadingUsers && users.length > 0 && (
          <Select
            mt="md"
            label="Select User"
            placeholder="Choose a user"
            data={users}
            value={selectedUser}
            onChange={setSelectedUser}
            searchable
            required
          />
        )}

        {selectedUser && (
          <Select
            mt="md"
            label="Select Role"
            placeholder="Choose a role"
            data={roles}
            value={selectedRole}
            onChange={setSelectedRole}
            required
            error={roleError ? roleError : null}
          />
        )}

        <Group mt="xl" position="right">
          <Button onClick={handleSubmit} loading={submitting}>
            Update Role
          </Button>
        </Group>
      </Paper>
    </Container>
  );
};

export default AssignSchoolUserRole;