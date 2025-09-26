import React from 'react';
import { AppShell, Flex, Text } from '@mantine/core';
import layout from '../../styles/layout.module.scss';

const AppFooter = () => {
  return (
    <AppShell.Footer className={layout.footer} px='sm'>
      <Flex align='center' gap='sm'>
        <Text
          component='a'
          target='_blank'
          size='l'
          fw={400}
          variant='gradient'
          gradient={{ from: 'teal', to: 'pink', deg: 152 }}
        >
        
        </Text>
      </Flex>
    </AppShell.Footer>
  );
};

export default AppFooter;
