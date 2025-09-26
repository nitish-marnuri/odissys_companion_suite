import { Card, Text, Group, ActionIcon, Flex } from '@mantine/core';
import React from 'react';
import { FaChevronRight } from 'react-icons/fa6';
import useCustomNavigation from '../../../../hooks/useCustomNavigation';
import WithPermission from '../../../../utils/WithPermissions';
import { PERMISSIONS } from '../../../../utils/Constants/permissions';

function AdminFunctionCard({ title, description, icon: Icon, to }) {
  const { goTo } = useCustomNavigation();
  return (
    <Card
      shadow='sm'
      padding='lg'
      radius='md'
      withBorder
      style={{ cursor: 'pointer', gap: 10, justifyContent: 'space-between' }}
      onClick={() => goTo({ to: `/admin/${to}` })}
    >
      <Group>
        {Icon && <Icon size={28} />}
        <div>
          <Text weight={600} size='lg'>
            {title}
          </Text>
          <Text size='sm' color='dimmed'>
            {description}
          </Text>
        </div>
      </Group>
     
        <ActionIcon variant='light' radius='xl' size='lg'>
          <FaChevronRight size={20} />
        </ActionIcon>
    </Card>
  );
}

export default AdminFunctionCard;
