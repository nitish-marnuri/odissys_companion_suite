import { Button, Center, Flex, Menu, Text } from '@mantine/core';
import React from 'react';
import { IoMdArrowDropdown } from 'react-icons/io';
import { MdArrowBackIosNew, MdArrowForwardIos } from 'react-icons/md';

const CustomPagination = ({limit, offset, totalCount, onLimitChange, onPageChange}) => {
  const currentPage = Math.floor(offset / limit) + 1;
  const totalPages = Math.ceil(totalCount / limit);

  return (
    <Flex
      justify={'flex-end'}
      gap={'lg'}
      align={'center'}
      w={'100%'}
      px={15}
      pb={10}
    >
      <Center inline>
        Rows per page:
        <Menu shadow='md' width={200}>
          <Menu.Target>
            <Button c={'gray'} variant='transparent' size='xs' p={5}>
              <Text>{limit}</Text> <IoMdArrowDropdown />
            </Button>
          </Menu.Target>
          <Menu.Dropdown w={100}>
            {[10, 15, 20, 25].map((num) => (
              <Menu.Item key={num} onClick={() => onLimitChange(num)}>
                {num}
              </Menu.Item>
            ))}
          </Menu.Dropdown>
        </Menu>
      </Center>

      <Text>
        {offset + 1} - {Math.min(offset + limit, totalCount)} of {totalCount}
      </Text>

      <Flex align='center' gap='xs'>
        <MdArrowBackIosNew
          style={{ cursor: currentPage > 1 ? 'pointer' : 'not-allowed' }}
          onClick={() => currentPage > 1 && onPageChange(offset - limit)}
        />
        <MdArrowForwardIos
          style={{
            cursor: currentPage < totalPages ? 'pointer' : 'not-allowed',
          }}
          onClick={() =>
            currentPage < totalPages && onPageChange(offset + limit)
          }
        />
      </Flex>
    </Flex>
  );
};

export default CustomPagination;
