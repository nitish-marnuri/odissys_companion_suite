import { Card, Text, Group, ActionIcon } from '@mantine/core';
import { FaChevronRight } from 'react-icons/fa6';
import useCustomNavigation from '../../../hooks/useCustomNavigation';
import classes from '../../AdminDashboard/Pages/AdminLandingPage/landingPage.module.css';

function FunctionCard({ title, description, icon: Icon, to }) {
  const { goTo } = useCustomNavigation();

  return (
    <Card
      shadow="sm"
      padding="lg"
      radius="md"
      withBorder
      className={classes.card}
      style={{
        cursor: 'pointer',
        display: 'flex',
        justifyContent: 'space-between',
        alignItems: 'center',
        minHeight: '160px',
        transition: 'box-shadow 150ms ease, transform 100ms ease',
      }}
      onClick={() => goTo({ to })}
    >
      <Group align="flex-start">
        {Icon && <Icon size={32} />}
        <div>
          <Text fw={600} size="lg">
            {title}
          </Text>
          <Text size="sm" c="dimmed">
            {description}
          </Text>
        </div>
      </Group>
      <ActionIcon variant="light" radius="xl" size="lg">
        <FaChevronRight size={20} />
      </ActionIcon>
    </Card>
  );
}

export default FunctionCard;