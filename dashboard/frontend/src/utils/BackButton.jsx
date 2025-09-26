import React from 'react';
import useCustomNavigation from '../hooks/useCustomNavigation';
import { Button, Tooltip } from '@mantine/core';
import { IoArrowBack } from 'react-icons/io5';

function BackButton() {
  const { goTo } = useCustomNavigation();
  return (
    <Tooltip withArrow label='Back' openDelay={500}>
      <Button color='red' variant='light' onClick={() => goTo({ to: -1 })}>
        <IoArrowBack />
      </Button>
    </Tooltip>
  );
}

export default BackButton;
