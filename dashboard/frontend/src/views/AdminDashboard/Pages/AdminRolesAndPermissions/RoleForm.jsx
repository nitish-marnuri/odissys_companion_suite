import { Button, Stack, TextInput } from '@mantine/core';
import { useForm } from '@mantine/form';
import React, { useEffect, useState } from 'react';
import {
  createRole,
  getRole,
  updateRole,
} from '../../../../api/Services/adminService';
import { showNotification } from '@mantine/notifications';
import { modals } from '@mantine/modals';

function RoleForm({ id, func }) {
  const [roleDetails, setRoleDetails] = useState({});
  console.log(id);
  useEffect(() => {
    if (id) fetchRole(id);
  }, [id]);
  useEffect(() => {
    if (roleDetails.name) {
      form.setValues({
        name: roleDetails.name,
        display_name: roleDetails.display_name,
      });
    }
  }, [roleDetails]);

  const fetchRole = async (id) => {
    try {
      const response = await getRole(id);
      setRoleDetails(response);
      console.log(response);
    } catch (error) {
      showNotification({
        title: 'Fetching role details failed',
        message: error?.response?.data?.error || 'An unexpected error occurred',
      });
    }
  };
  console.log(roleDetails);
  const form = useForm({
    initialValues: {
      name: roleDetails.name || '',
      display_name: roleDetails.display_name || '',
    },
    validate: {
      name: (value) => {
        if (!/^[a-z0-9_]+$/.test(value)) {
          return 'Name must be lowercase, with no spaces. Use underscores for separation.';
        }
        return null;
      },
    },
  });

  const handleSubmit = form.onSubmit(async ({ name, display_name }) => {
    try {
      func == 'Create'
        ? await createRole({
            name,
            display_name,
          })
        : await updateRole(id, {
            name,
            display_name,
          });

      modals.closeAll();
      showNotification({
        title: `${func} Role successful`,
      });
    } catch (error) {
      showNotification({
        title: `${func} Role failed`,
        message: error?.response?.data?.error || 'Something went wrong',
        color: 'red',
      });
    }
  });

  return (
    <form onSubmit={handleSubmit}>
      <Stack>
        <TextInput
          label='Name'
          placeholder='Unique identifier, no spaces'
          {...form.getInputProps('name')}
        />
        <TextInput
          label='Display Name'
          placeholder='User friendly name'
          {...form.getInputProps('display_name')}
        />
        <Button type='submit'>Submit</Button>
      </Stack>
    </form>
  );
}

export default RoleForm;
