import {
  TextInput,
  Checkbox,
  Paper,
  Title,
  Text,
  Container,
  Group,
  Button,
  Flex,
  Textarea,
  Select,
} from '@mantine/core';
import { useForm } from '@mantine/form';
import { showNotification } from '@mantine/notifications';
import useCustomNavigation from '../../../hooks/useCustomNavigation';
import { createSchoolOnboarding } from '../../../api/Services/schoolService';

// Choice arrays
const SECTOR_CHOICES = [
  'Middle',
  'Nursery',
  'Primary',
  'Secondary',
  'Special',
  'Not Applicable',
];

const TYPE_CHOICES = [
  'Not Applicable',
  'Infants & Juniors',
  'Juniors',
  'Middle',
  'Nursery',
  'Nursery & Infants',
  'Nursery, Infants & Juniors',
  'Primary',
  'Secondary',
  'Special',
];

const MEDIUM_CHOICES = [
  'Not Applicable',
  'Bilingual',
  'Dual Stream',
  'English',
  'English with significant Welsh',
  'Transitional',
  'Welsh',
];

const OnboardCreate = () => {
  const { goTo } = useCustomNavigation();

  const form = useForm({
    initialValues: {
      name: '',
      emails: '',
      address: '',
      postcode: '',
      sector: '',
      type: '',
      medium: '',
      aln: false,
      local_authority: '',
      website: '',
      telephone: '',
      religious_charter: '',
      subscribed: true,
      logo: '',
      school_number: '',
    },
    validate: {
      name: (value) => (value.length < 2 ? 'School name is required' : null),
      postcode: (value) => (value ? null : 'Postcode is required'),
      website: (value) =>
        value && !/^https?:\/\/.+\..+/.test(value)
          ? 'Enter a valid URL (http/https)'
          : null,
      emails: (value) =>
        value && !/^(\S+@\S+\.\S+)(,\s*\S+@\S+\.\S+)*$/.test(value)
          ? 'Enter valid comma-separated emails'
          : null,
    },
  });

  const handleSubmit = form.onSubmit(async (values) => {
    try {
      await createSchoolOnboarding(values);
      showNotification({
        title: 'Success',
        message: 'School onboarding request submitted successfully!',
        color: 'green',
      });
      goTo({ to: '/school' });
    } catch (error) {
      showNotification({
        title: 'Submission Failed',
        message: error?.response?.data?.message || 'Something went wrong',
        color: 'red',
      });
    }
  });

  return (
    <Container size={640}>
      <Title ta="center">School Onboarding Request</Title>
      <Text c="dimmed" size="sm" ta="center" mt={5}>
        Please fill out the school details
      </Text>

      <Paper withBorder shadow="md" p={30} mt={30} radius="md" style={{ minWidth: 400 }}>
        <form onSubmit={handleSubmit}>
          <TextInput label="School Name" placeholder="Enter school name" required {...form.getInputProps('name')} />
          <TextInput label="Emails" placeholder="Comma-separated emails" mt="md" {...form.getInputProps('emails')} />
          <Textarea label="Address" placeholder="Enter school address" required mt="md" {...form.getInputProps('address')} />
          <TextInput label="Postcode" placeholder="Postcode" required mt="md" {...form.getInputProps('postcode')} />

          {/* Dropdowns */}
          <Select
            label="Sector"
            placeholder="Select sector"
            mt="md"
            data={SECTOR_CHOICES}
            {...form.getInputProps('sector')}
          />
          <Select
            label="Type"
            placeholder="Select type"
            mt="md"
            data={TYPE_CHOICES}
            {...form.getInputProps('type')}
          />
          <Select
            label="Medium"
            placeholder="Select medium"
            mt="md"
            data={MEDIUM_CHOICES}
            {...form.getInputProps('medium')}
          />

          <Checkbox label="ALN (Additional Learning Needs)" mt="md" {...form.getInputProps('aln', { type: 'checkbox' })} />
          <TextInput label="Local Authority" placeholder="Local Authority" mt="md" {...form.getInputProps('local_authority')} />
          <TextInput label="Website" placeholder="https://example.com" mt="md" {...form.getInputProps('website')} />
          <TextInput label="Telephone" placeholder="Telephone number" mt="md" {...form.getInputProps('telephone')} />
          <TextInput label="Religious Charter" placeholder="Religious charter (if any)" mt="md" {...form.getInputProps('religious_charter')} />
          <TextInput label="Logo URL" placeholder="Logo URL" mt="md" {...form.getInputProps('logo')} />
          <TextInput label="School Number" placeholder="School number" mt="md" {...form.getInputProps('school_number')} />

          <Group position="right" mt="lg">
            <Button type="submit">Submit Request</Button>
          </Group>
        </form>
      </Paper>
    </Container>
  );
};

export default OnboardCreate;
