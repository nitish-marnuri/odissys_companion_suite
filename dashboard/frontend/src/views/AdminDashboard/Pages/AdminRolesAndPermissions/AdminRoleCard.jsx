import { Anchor, Avatar, Card, Flex, Group, Text, Title } from '@mantine/core';
import React from 'react';
import useCustomNavigation from '../../../../hooks/useCustomNavigation';
import WithPermission from '../../../../utils/WithPermissions';
import { PERMISSIONS } from '../../../../utils/Constants/permissions';
import { userPermissionStore } from '../../../../store/userPermissionStore';

function AdminRoleCard({ id, display_name, name }) {
  const { goTo } = useCustomNavigation();
  const total = id * Math.floor(Math.random() * 30);
  const permissions = userPermissionStore((state) => state.permissions);
  return (
    <Card shadow='sm' withBorder>
      <Flex direction={'column'}>
        <Group justify='space-between'>
          <Text size='sm' c={'dimmed'}>
            {total} users
          </Text>
          <Avatar.Group>
            {/* // later to make the number of avatars appear according to number of
            users */}
            <Avatar src={null} color='cyan' />
            <Avatar src={null} color='indigo' />
            <Avatar src={null} color='red' />
            <Avatar>
              <Text size='xs'>{total - 3}</Text>
            </Avatar>
          </Avatar.Group>
        </Group>
        <Text size='lg' order={5}>
          {display_name}
        </Text>
        {permissions.includes(PERMISSIONS.CAN_EDIT_ROLES) ? (
          <Anchor
            underline='never'
            size='sm'
            onClick={() =>
              goTo({ to: name, state: { id: id, title: display_name } })
            }
          >
            Edit Role
          </Anchor>
        ) : null}
      </Flex>
    </Card>
  );
}

export default AdminRoleCard;
