import { ActionIcon, Text } from '@mantine/core';
import { modals } from '@mantine/modals';
import React from 'react';
import { MdDelete } from 'react-icons/md';
import { deleteRole } from '../../../../api/Services/adminService';
import { showNotification } from '@mantine/notifications';
import useCustomNavigation from '../../../../hooks/useCustomNavigation';

function AdminDeleteRole({ id, title }) {
  const { goTo } = useCustomNavigation();
  const openDeleteModal = () =>
    modals.openConfirmModal({
      title: `Delete ${title} role`,
      centered: true,
      children: (
        <Text size='sm'>
          Are you sure you want to delete {title} role? This action is
          irreversible
        </Text>
      ),
      labels: { confirm: 'Delete role', cancel: 'Cancel' },
      confirmProps: { color: 'red' },
      onCancel: () => console.log('Cancel'),
      onConfirm: () => deleteRoleConfirm(id),
    });

  const deleteRoleConfirm = async (id) => {
    try {
      const response = await deleteRole(id);
      if (response.status == 204) {
        showNotification({
          title: 'Role deleted successfully',
          message: `${title} deleted successfully`,
        });
      }
      goTo({ to: -1 });
    } catch (err) {
      showNotification({
        title: 'Could not delete role',
        message: err.response?.data?.error || 'An unexpected error occurred',
      });
    }
  };
  return (
    <ActionIcon
      onClick={openDeleteModal}
      variant='light'
      color={'red'}
      aria-label='Settings'
    >
      <MdDelete />
    </ActionIcon>
  );
}

export default AdminDeleteRole;
