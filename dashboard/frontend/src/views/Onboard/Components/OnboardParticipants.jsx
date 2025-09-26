import { Container, SimpleGrid, Title } from '@mantine/core';
import { FcUpload, FcAddDatabase } from 'react-icons/fc';
import FunctionCard from './FunctionCard';

const OnboardParticipants = () => {
  const tiles = [
    {
      title: 'Bulk Upload',
      description: 'Upload multiple participants using Excel template',
      icon: FcUpload,
      to: '/school/participants/bulk',
    },
    {
      title: 'Single Entry',
      description: 'Add one participant at a time (coming soon)',
      icon: FcAddDatabase,
      to: '/school/participants/single',
    },
  ];

  return (
    <Container fluid p={0}>
      <Title py={15} order={2} mb={10} c="dark">
        Participant Management
      </Title>
      <SimpleGrid cols={{ base: 1, sm: 2 }} spacing="lg">
        {tiles.map((item, i) => (
          <FunctionCard key={i} {...item} />
        ))}
      </SimpleGrid>
    </Container>
  );
};

export default OnboardParticipants;