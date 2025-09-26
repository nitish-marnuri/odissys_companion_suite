import {
  Container,
  SimpleGrid,
  Title,
  Text,
  Flex,
} from '@mantine/core';
import { FcHome, FcDepartment, FcConferenceCall } from 'react-icons/fc';
import FunctionCard from './FunctionCard';
import { useState, useEffect } from 'react';
import { getCachedUser } from '../../../api/Services/authService';
import './School.css';

const School = () => {
  const [schoolName, setSchoolName] = useState('Loading...');
  const [user, setUser] = useState(null);

  useEffect(() => {
    const cachedUser = getCachedUser();
    setUser(cachedUser || null);

    if (cachedUser) {
      if (cachedUser.has_schools && cachedUser.schools.length > 0) {
        const names = cachedUser.schools.map((s) => s.name).join(', ');
        setSchoolName(names);
      } else {
        setSchoolName('No assigned schools');
      }
    } else {
      setSchoolName('No assigned schools');
    }
  }, []);

  if (!user) return null;

  const allTiles = [
    {
      title: 'School Onboarding',
      description: 'Create and onboard a new school',
      icon: FcDepartment,
      to: '/school/create',
    },
    {
      title: 'Add Participants',
      description: 'Manage and onboard participants',
      icon: FcConferenceCall,
      to: '/school/participants',
    },
    {
      title: 'Assign Role to School User',
      description: 'Assign gatekeeper, DSL, or staff to a school user',
      icon: FcConferenceCall,
      to: '/school/user/assign',
    },
  ];

  const visibleTiles = allTiles.filter(tile => {
    if (tile.title === 'School Onboarding') {
      return user.type === 'admin' || user.has_schools === false;
    }
    return user.has_schools === true;
  });

  return (
    <Container fluid p={0}>
      <Title py={15} order={2} mb={10} c="dark">
        Schools
      </Title>

      <Flex align="center" mb="lg" className="school-name-container">
        <FcHome size={28} />
        <div className="school-name-text">
          <Text fw={700} size="sm" c="dimmed">
            School Name:
          </Text>
          <Text fw={600} size="md">
            {schoolName}
          </Text>
        </div>
      </Flex>

      <SimpleGrid cols={{ base: 1, sm: 2 }} spacing="lg">
        {visibleTiles.map((item, i) => (
          <FunctionCard key={i} {...item} />
        ))}
      </SimpleGrid>
    </Container>
  );
};

export default School;