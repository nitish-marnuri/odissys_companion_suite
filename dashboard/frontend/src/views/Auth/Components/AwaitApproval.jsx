import {
  Paper,
  Title,
  Text,
  Button,
  Container,
  Anchor,
  Center,
  Box,
  rem,
  Stack,
  Flex,
} from '@mantine/core';
import { FaArrowLeft } from 'react-icons/fa6';
import useCustomNavigation from '../../../hooks/useCustomNavigation';
import { RiHourglass2Fill } from 'react-icons/ri';

const AwaitApproval = () => {
  const { goTo } = useCustomNavigation();
  return (
    <Container size={460} my={30}>
      <Title ta={'center'}>You're almost in!</Title>
      <Text c='dimmed' fz='sm' ta='center'>
        Thanks for signing up with Odissys. Please check your email and wait for
        admin approval to complete your onboarding.
      </Text>

      <Paper withBorder shadow='md' p={30} radius='md' mt='xl'>
        <Stack ta={'center'} mt='lg'>
          <Flex align={'center'} justify={'center'}>
            <RiHourglass2Fill size={48} />
          </Flex>
          <Text ta='center' c='dimmed' size='sm'>
            Need help? Contact support@odissys.com
          </Text>
          <Anchor c='dimmed' onClick={() => goTo({ to: '/login' })} size='sm'>
            <Center inline>
              <FaArrowLeft
                style={{ width: rem(12), height: rem(12) }}
                stroke={1.5}
              />
              <Box ml={5}>Back to the login page</Box>
            </Center>
          </Anchor>
        </Stack>
      </Paper>
    </Container>
  );
};

export default AwaitApproval