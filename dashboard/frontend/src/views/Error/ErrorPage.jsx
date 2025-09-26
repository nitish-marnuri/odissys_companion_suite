import {
  Button,
  Center,
  Container,
  Flex,
  Image,
  SimpleGrid,
  Text,
  Title,
} from '@mantine/core';


import useCustomNavigation from '../../hooks/useCustomNavigation';

function ErrorPage({ title, text, image }) {
  const { goTo } = useCustomNavigation();
  return (
    <Container py={80} px={20}>
      <Flex
        direction={'column'}
      >
        
        <Image src={image} />
        <Flex direction={'column'} align={'center'}>
          <Title order={1} >{title}</Title>
          <Text c='dimmed' style={{textAlign: 'center'}} >
            {text}
          </Text>
          <Button
            size='md'
            mt='xl'
            onClick={() => goTo({ to: '/home' })}
          >
            Get back to home page
          </Button>
        </Flex>
      </Flex>
    </Container>
  );
}

export default ErrorPage;
