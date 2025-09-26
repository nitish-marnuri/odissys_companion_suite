import { ActionIcon, TextInput } from '@mantine/core';
import { modals } from '@mantine/modals';
import React from 'react';
import { MdEdit } from 'react-icons/md';
import RoleForm from './RoleForm';


function AdminEditButton({ id }) {
 
  const editModal = () =>
    modals.open({
      title: `Edit Role`,
      centered: true,
      children: <RoleForm func='Edit' id={id} />,
      labels: { confirm: 'Delete role', cancel: 'Cancel' },
    });

  return (
    <ActionIcon onClick={editModal} variant='light' aria-label='Settings'>
      <MdEdit />
    </ActionIcon>
  );
}

export default AdminEditButton;
