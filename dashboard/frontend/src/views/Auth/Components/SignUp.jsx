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
  Select,
  Textarea,
  Loader,
} from '@mantine/core';

import { useForm } from '@mantine/form';

import useCustomNavigation from '../../../hooks/useCustomNavigation';
import { showNotification } from '@mantine/notifications';
import { createUserRequest } from '../../../api/Services/adminService';
import { useEffect, useState } from 'react';
import { getAllSchools } from '../../../api/Services/schoolService';

const SignUp = () => {
  const { goTo } = useCustomNavigation();
  const [loading, setLoading] = useState(false);
  const [schools, setSchoolsList] = useState([]);

  const fetchAllSchools = async () => {
    try {
      const response = await getAllSchools();
      const formattedSchools = response.map((school) => ({
        value: school.id.toString(),
        label: school.name,
      }));
      setSchoolsList(formattedSchools);
      console.log('Schools:', formattedSchools);
    } catch (error) {
      showNotification({
        title: 'Error fetching schools',
        message: error?.response?.data?.detail,
      });
    }
  };

  useEffect(() => {
    fetchAllSchools();
  }, []);

  const form = useForm({
    initialValues: {
      forename: '',
      surname: '',
      email: '',
      school_id: '',
      school_name: '',
      type: 'staff',
      justification: '',
      terms: false,
    },
    validate: {
      email: (value) =>
        /^\S+@\S+\.\S+$/.test(value) ? null : 'Invalid email format',
      forename: (value) =>
        value.trim().length > 0 ? null : 'First name is required',
      surname: (value) =>
        value.trim().length > 0 ? null : 'Last name is required',
      school_id: (value) => (value ? null : 'School name is required'),
      terms: (value) => (value ? null : 'You must agree to the terms'),
    },
  });

  const handleSubmit = form.onSubmit(
    async ({
      email,
      forename,
      surname,
      school_id,
      type,
      school_name,
      justification,
    }) => {
      setLoading(true);

      try {
        await createUserRequest({
          email,
          forename,
          surname,
          school_id,
          school_name,
          justification,
          type,
        });
        setLoading(false);
        goTo({ to: '/await-approval' }); // Redirect after successful registration
      } catch (error) {
        setLoading(false);
        showNotification({
          title: 'Registration Failed',
          message: error?.response?.data?.message || 'Something went wrong',
          color: 'red',
        });
      }
    }
  );

  return (
    <Container size={540}>
      <Title ta='center'> Odissys </Title>
      <Text c='dimmed' size='sm' ta='center' mt={5}>
        Enter your details to get an account &#128075;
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
          <TextInput
            label='First Name'
            placeholder='First Name'
            required
            mt='md'
            {...form.getInputProps('forename')}
          />
          <TextInput
            label='Last Name'
            placeholder='Last Name'
            required
            mt='md'
            {...form.getInputProps('surname')}
          />
          <TextInput
            label='Type'
            placeholder='Type'
            required
            disabled
            mt='md'
            {...form.getInputProps('type')}
          />
          <Select
            label='School'
            clearable
            searchable
            placeholder='School'
            data={schools}
            value={form.values.school_id}
            {...form.getInputProps('school_id')}
            mt={'md'}
          />
          <Textarea
            label='Message'
            placeholder='(optional) Reason for account creation request'
            {...form.getInputProps('justification')}
            rows={4}
            mt={'md'}
          />
          <Flex direction='column' justify='space-between' mt='lg'>
            <Checkbox
              label='I agree to privacy policy & terms'
              {...form.getInputProps('terms', { type: 'checkbox' })}
            />
          </Flex>
          <Button fullWidth mt='md' mb='md' type='submit'>
            {loading ? <Loader size={'sm'} color='white' /> : 'Sign up'}
          </Button>
        </form>
        <Flex justify={'center'}>
          <Anchor onClick={() => goTo({ to: '/login' })} size='sm'>
            Sign in instead
          </Anchor>
        </Flex>
      </Paper>
    </Container>
  );
};

export default SignUp;
