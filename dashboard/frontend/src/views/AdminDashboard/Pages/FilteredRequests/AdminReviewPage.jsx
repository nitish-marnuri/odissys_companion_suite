import React, { useEffect, useState } from 'react';
import {
  Paper,
  Title,
  Text,
  Container,
  Group,
  Button,
  Textarea,
  Divider,
  Badge,
  Flex,
  Loader,
  Center,
} from '@mantine/core';
import { useForm } from '@mantine/form';
import { showNotification } from '@mantine/notifications';
import { useParams } from 'react-router-dom';
import dayjs from 'dayjs';
import { getOnboardingRequestById, reviewSchoolOnboardingRequest } from '../../../../api/Services/schoolService';
import useCustomNavigation from '../../../../hooks/useCustomNavigation';
import './AdminReviewPage.css';

// Compact info row for multiple fields in a row
const InfoRowCompact = ({ label, value }) => (
  <div className="info-row-compact">
    <Text className="label">{label}</Text>
    <Text className="value">{value || '—'}</Text>
  </div>
);

const AdminReviewPage = () => {
  const { id } = useParams();
  const { goTo } = useCustomNavigation();
  const [loading, setLoading] = useState(true);

  const form = useForm({
    initialValues: {
      id: '',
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
      status: '',
      reviewed_at: '',
      created_at: '',
      updated_at: '',
      reviewed_by: '',
      submitted_by: '',
      comments: '',
    },
  });

  useEffect(() => {
    const fetchData = async () => {
      try {
        const data = await getOnboardingRequestById(id);
        form.setValues(data);
      } catch {
        showNotification({ title: 'Error', message: 'Failed to load request', color: 'red' });
      } finally {
        setLoading(false);
      }
    };
    fetchData();
  }, [id]);

  const handleAction = async (action) => {
    const actionText =
      action === 'approve' ? 'approve' :
      action === 'reject' ? 'reject' :
      'request changes';

    const confirmed = window.confirm(`Are you sure you want to ${actionText} this request?`);
    if (!confirmed) return;

    try {
      await reviewSchoolOnboardingRequest(id, { action, comments: form.values.comments });
      showNotification({
        title: 'Success',
        message: `Request ${action.replace('_', ' ')} successfully`,
        color: 'green',
      });
      goTo({ to: '/admin' });
    } catch {
      showNotification({ title: 'Error', message: 'Failed to update status', color: 'red' });
    }
  };

  if (loading) {
    return (
      <div className="loader-center">
        <Loader color="blue" />
      </div>
    );
  }

  const statusColor =
    form.values.status?.toLowerCase() === 'pending'
      ? 'yellow'
      : form.values.status?.toLowerCase() === 'approved'
      ? 'green'
      : form.values.status?.toLowerCase() === 'rejected'
      ? 'red'
      : 'gray';

  return (
    <Container size="lg">
      <Title className="admin-review-title">Review School Onboarding Request</Title>

      <Paper withBorder shadow="md" p="lg" radius="md">
        <Flex justify="space-between" mb="md" align="center" wrap="wrap">
          <Text fw={600} size="lg">{form.values.name}</Text>
          <Badge color={statusColor} size="lg">{form.values.status || '—'}</Badge>
        </Flex>

        <Divider mb="sm" label="General Information" />
        <Flex wrap="wrap" className="flex-gap-md">
          <InfoRowCompact label="School Number" value={form.values.school_number} />
          <InfoRowCompact label="Sector" value={form.values.sector} />
          <InfoRowCompact label="Type" value={form.values.type} />
          <InfoRowCompact label="Medium" value={form.values.medium} />
          <InfoRowCompact label="Religious Charter" value={form.values.religious_charter} />
          <InfoRowCompact label="ALN" value={form.values.aln ? 'Yes' : 'No'} />
          <InfoRowCompact label="Subscribed" value={form.values.subscribed ? 'Yes' : 'No'} />
        </Flex>

        <Divider my="sm" label="Contact Details" />
        <Flex wrap="wrap" className="flex-gap-md">
          <InfoRowCompact label="Emails" value={form.values.emails} />
          <InfoRowCompact label="Telephone" value={form.values.telephone} />
          <InfoRowCompact label="Website" value={form.values.website} />
          <InfoRowCompact label="Address" value={form.values.address} />
          <InfoRowCompact label="Postcode" value={form.values.postcode} />
          <InfoRowCompact label="Local Authority" value={form.values.local_authority} />
        </Flex>

        <Divider my="sm" label="Submission Metadata" />
        <Flex wrap="wrap" className="flex-gap-md">
          <InfoRowCompact label="Submitted By" value={form.values.submitted_by} />
          <InfoRowCompact label="Created At" value={dayjs(form.values.created_at).format('DD MMM YYYY, HH:mm')} />
          <InfoRowCompact label="Updated At" value={dayjs(form.values.updated_at).format('DD MMM YYYY, HH:mm')} />
          <InfoRowCompact label="Reviewed By" value={form.values.reviewed_by} />
          <InfoRowCompact
            label="Reviewed At"
            value={form.values.reviewed_at ? dayjs(form.values.reviewed_at).format('DD MMM YYYY, HH:mm') : '—'}
          />
        </Flex>

        <Divider my="sm" label="Admin Comments" />
        <Textarea
          placeholder="Enter comments..."
          mt="md"
          value={form.values.comments}
          readOnly={form.values.status?.toLowerCase() !== 'pending'}
          onChange={(e) => form.setFieldValue('comments', e.target.value)}
        />

        {form.values.status?.toLowerCase() === 'pending' && (
          <Group position="right" mt="lg" spacing="sm">
            <Button
              className="action-button"
              variant="gradient"
              gradient={{ from: 'teal', to: 'lime', deg: 45 }}
              onClick={() => handleAction('approve')}
            >
              Approve
            </Button>

            <Button
              className="action-button"
              variant="gradient"
              gradient={{ from: 'red', to: 'pink', deg: 45 }}
              onClick={() => handleAction('reject')}
            >
              Reject
            </Button>

            <Button
              className="action-button"
              variant="gradient"
              gradient={{ from: 'orange', to: 'yellow', deg: 45 }}
              onClick={() => handleAction('request_changes')}
            >
              Request Changes
            </Button>
          </Group>
        )}
      </Paper>
    </Container>
  );
};

export default AdminReviewPage;