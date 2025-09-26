import {
  TextInput,
  PasswordInput,
  Checkbox,
  Anchor,
  Paper,
  Title,
  Text,
  Container,
  Group,
  Button,
  Flex,
  Tooltip,
  Loader,
} from '@mantine/core';

import useCustomNavigation from '../../../hooks/useCustomNavigation';
import { showNotification } from '@mantine/notifications';
import { useForm } from '@mantine/form';
import {
  login,
  getAndSetCacheUserInfo,
} from '../../../api/Services/authService';
import { useState } from 'react';

const Login = () => {
  const { goTo } = useCustomNavigation();
  const [loading, setLoading] = useState(false);

  const form = useForm({
    initialValues: {
      email: '',
      password: '',
    },
    validate: {
      email: (value) =>
        /^\S+@\S+\.\S+$/.test(value) ? null : 'Invalid email format',

      // password: (value) =>
      //   /^(?=.*[A-Z])(?=.*\d).{8,}$/.test(value)
      //     ? null
      //     : 'Must contain 8+ chars, a number & uppercase letter',
    },
  });

  const handleSubmit = form.onSubmit(async ({ email, password }) => {
    setLoading(true);
    try {
      const response = await login({
        email,
        password,
      });
      localStorage.setItem('token', response.token);
      await getAndSetCacheUserInfo();
      setLoading(false);
      goTo({ to: '/school' }); // Redirect after successful registration
    } catch (error) {
      setLoading(false);
      showNotification({
        title: 'Login Failed',
        message: error?.response?.data?.message || 'Something went wrong',
        color: 'red',
      });
    }
  });
  return (
    <Container size={540}>
      <Title ta='center'> Odissys </Title>
      <Text c='dimmed' size='sm' ta='center' mt={5}>
        Welcome &#128075;
      </Text>

      <Paper
        withBorder
        shadow='md'
        p={30}
        mt={30}
        radius='md'
        style={{ minWidth: 400 }}
      >
        <form onSubmit={handleSubmit}>
          <TextInput
            label='Email'
            placeholder='Email'
            required
            {...form.getInputProps('email')}
          />
          <PasswordInput
            label='Password'
            placeholder='Your password'
            required
            mt='md'
            {...form.getInputProps('password')}
          />
          <Flex justify='space-between' mt='lg'>
            <Checkbox label='Remember me' />{' '}
            <Tooltip label={'You will be redirected to the laravel app'}>
              <Anchor
                href='http://localhost:80/password-reset'
                target='_blank'
                size='sm'
              >
                Forgot password?
              </Anchor>
            </Tooltip>
          </Flex>
          <Button fullWidth mt='md' mb='md' type='submit'>
            {loading ? <Loader size={'sm'} color='white' /> : 'Log in '}
          </Button>
        </form>
        <Flex style={{ fontSize: 14 }} justify={'center'} align={'center'}>
          New to our platform ? &nbsp;{' '}
          <Anchor onClick={() => goTo({ to: '/sign-up' })} size='sm'>
            Create an account
          </Anchor>
        </Flex>
      </Paper>
    </Container>
  );
};

export default Login;
