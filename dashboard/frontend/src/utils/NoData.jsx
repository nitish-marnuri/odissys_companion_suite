import { Center, Text, Flex } from '@mantine/core';
import { MdOutlineInbox } from 'react-icons/md';

const NoData = ({ message = 'No data available' }) => (
  <Center style={{ minHeight: '200px', flexDirection: 'column' }}>
    <MdOutlineInbox size={48} color='gray' />
    <Text color='dimmed' mt='sm'>
      {message}
    </Text>
  </Center>
);

export default NoData;
