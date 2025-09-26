import {
  Anchor,
  Card,
  Group,
  Loader,
  SimpleGrid,
  Text,
  UnstyledButton,
  useMantineTheme,
} from '@mantine/core';
import classes from './adminUtils.module.css';
import { FaCheck } from 'react-icons/fa6';
import { IoClose } from 'react-icons/io5';
import { FiLoader } from 'react-icons/fi';
import { MdOutlineDensitySmall } from 'react-icons/md';
import { useEffect, useState } from 'react';

import { showNotification } from '@mantine/notifications';
import { FcDepartment } from 'react-icons/fc';

import WithPermission from '../../../utils/WithPermissions';
import useCustomNavigation from '../../../hooks/useCustomNavigation';

const OnboardingRequestsCard = ({ getOnboardingRequests, entity }) => {
  const theme = useMantineTheme();
  const { goTo } = useCustomNavigation();
  const [loading, setLoading] = useState(true);

  const [requestCounts, setRequestCounts] = useState({
    pending: 0,
    approved: 0,
    rejected: 0,
    all: 0,
  });

  useEffect(() => {
    getOnboardingRequests()
      .then((response) => {
        const data = response.results || response;

        const pendingCount = data.filter(
          (item) => item.status === 'PENDING'
        ).length;
        const approvedCount = data.filter(
          (item) => item.status === 'APPROVED'
        ).length;
        const rejectedCount = data.filter(
          (item) => item.status === 'REJECTED'
        ).length;

        setRequestCounts({
          pending: pendingCount,
          approved: approvedCount,
          rejected: rejectedCount,
          all: data.length,
        });

        setLoading(false);
      })
      .catch((error) => {
        showNotification({
          title: 'Error fetching onboarding requests',
          message: error?.response?.data?.error,
        });
        setLoading(false);
      });
  }, []);

  const states = [
    {
      title: 'Pending',
      icon: FiLoader,
      color: 'blue',
      amount: requestCounts.pending,
    },
    {
      title: 'Approved',
      icon: FaCheck,
      color: 'green',
      amount: requestCounts.approved,
    },
    {
      title: 'Rejected',
      icon: IoClose,
      color: 'red',
      amount: requestCounts.rejected,
    },
    {
      title: 'All',
      icon: MdOutlineDensitySmall,
      color: 'red',
      amount: requestCounts.all,
    },
  ];

  const items = states.map((item) => (
    <UnstyledButton
      onClick={() => goTo({ to: `${item.title.toLowerCase()}` })}
      key={item.title}
      className={classes.item}
    >
      <item.icon color={theme.colors[item.color][6]} size={32} />
      <Text size='xs' mt={7}>
        {item.title}
      </Text>
      <Anchor size='xs' c='dimmed' style={{ lineHeight: 1 }}>
        {loading ? <Loader size={10} color='gray' /> : item.amount}
      </Anchor>
    </UnstyledButton>
  ));

  return (
    <Card
      withBorder
      radius='md'
      shadow='sm'
      padding='lg'
      className={classes.card}
    >
      <Group justify='space-between'>
        <Group gap={10}>
          <FcDepartment size={24} />
          <Text weight={600} size='lg'>
            {entity} Onboarding Requests
          </Text>
        </Group>

        <Text size='sm' c='dimmed' style={{ lineHeight: 1 }}>
          View , Approve or Reject {entity} onboarding requests
        </Text>
      </Group>
      <SimpleGrid cols={4} mt='md'>
        {items}
      </SimpleGrid>
    </Card>
  );
};

const OnboardingRequestsCardWithPermission = WithPermission(
  OnboardingRequestsCard
);

export default OnboardingRequestsCardWithPermission;
