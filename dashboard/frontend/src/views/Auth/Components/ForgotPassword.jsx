import {
  Paper,
  Title,
  Text,
  TextInput,
  Button,
  Container,
  Anchor,
  Center,
  Box,
  rem,
  Stack,
} from '@mantine/core';
import { FaArrowLeft } from 'react-icons/fa6';
import useCustomNavigation from '../../../hooks/useCustomNavigation';
import { useForm } from '@mantine/form';
import { handleForgotPassword } from '../../../api/Services/authService';
import { showNotification } from '@mantine/notifications';

const ForgotPassword = () => {
  const { goTo } = useCustomNavigation();

  const form = useForm({
    initialValues: {
      email: '',
    },
    validate: {
      email: (value) =>
        /^\S+@\S+\.\S+$/.test(value) ? null : 'Invalid email format',
    },
  });

  const handleSubmit = form.onSubmit(async ({ email }) => {
    try {
      const response = await handleForgotPassword({
        email,
      });
      console.log('Forgot password success:', response);
      showNotification({
        title: 'Request received',
        message: response.message,
        color: 'green',
        autoClose: '5000'
      });
       goTo({ to: '/login' })
    } catch (error) {
      showNotification({
        title: 'Request failed',
        message: error?.response?.data?.message || 'Something went wrong',
        color: 'red',
      });
    }
  });

  return (
    <Container size={460} my={30}>
      <Title ta={'center'}>Forgot your password?</Title>
      <Text c='dimmed' fz='sm' ta='center'>
        Enter your email to get a reset link
      </Text>

      <Paper withBorder shadow='md' p={30} radius='md' mt='xl'>
        <form onSubmit={handleSubmit}>
          <TextInput
            label='Your email'
            placeholder='Email'
            required
            {...form.getInputProps('email')}
          />
          <Stack ta={'center'} mt='lg'>
            <Button type='submit'>Reset password</Button>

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
        </form>
      </Paper>
    </Container>
  );
};

export default ForgotPassword;
