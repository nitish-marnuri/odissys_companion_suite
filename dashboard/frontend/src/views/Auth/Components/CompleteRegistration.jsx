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
  PasswordInput,
  Stack,
  Progress,
} from '@mantine/core';
import { FaArrowLeft } from 'react-icons/fa6';
import useCustomNavigation from '../../../hooks/useCustomNavigation';
import { useForm } from '@mantine/form';
import { useMemo } from 'react';
import {
  getPasswordStrength,
  passwordStrengthColor,
} from '../../../utils/Functions/auth';
import { useParams } from 'react-router-dom';
import { showNotification } from '@mantine/notifications';
import { completeRegistration } from '../../../api/Services/adminService';

const CompleteRegistration = () => {
  const { goTo } = useCustomNavigation();
  const { token } = useParams();
  const form = useForm({
    initialValues: {
      password: '',
      password_confirmation: '',
    },
    validate: {
      password: (value) =>
        value.length >= 8 && /[0-9]/.test(value) && /[!@#$%^&*]/.test(value)
          ? null
          : 'Password must be at least 8 characters and include a number and special character',
      password_confirmation: (value, values) => {
        return value !== values.password ? 'Passwords do not match' : null;
      },
    },
  });

  const handleSubmit = form.onSubmit(
    async ({ password, password_confirmation }) => {
      try {
        const response = await completeRegistration({
          token,
          password,
          password_confirmation,
        });
        showNotification({
          color: 'green',
          title: 'password set',
          message: response?.message || 'Password set successfully',
        });
        goTo({ to: '/login' });
      } catch (error) {
        showNotification({
          color: 'red',
          title: 'error',
          message: error?.message || 'Account confirmation failed',
        });
      }
    }
  );

  const passwordStrength = useMemo(
    () => getPasswordStrength(form.values.password),
    [form.values.password]
  );

  return (
    <Container size={460} my={30}>
      <Title ta={'center'}>Complete Registration &#128274;</Title>
      <Text c='dimmed' fz='sm' ta='center'>
        Create a password to access your account <br />
      </Text>

      <Paper withBorder shadow='md' p={30} radius='md' mt='xl'>
        <form onSubmit={handleSubmit}>
          <PasswordInput
            label='New Password'
            placeholder='New password'
            required
            mt='md'
            {...form.getInputProps('password')}
          />

          {form.values.password.length > 0 && (
            <Progress
              value={passwordStrength}
              color={passwordStrengthColor(passwordStrength)}
              size='sm'
              mt={5}
              radius='xl'
            />
          )}
          <PasswordInput
            label='Confirm Password'
            placeholder='Confirm password'
            required
            mt='md'
            {...form.getInputProps('password_confirmation')}
          />
          <Stack ta={'center'} mt='lg'>
            <Button type='submit'>Submit</Button>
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

export default CompleteRegistration;
