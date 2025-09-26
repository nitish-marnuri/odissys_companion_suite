import React, { useEffect, useState } from 'react';
import dayjs from 'dayjs';
import advancedFormat from 'dayjs/plugin/advancedFormat';
import '../FilteredRequests/filteredRequests.css';
import {
  Center,
  Flex,
  Grid,
  Input,
  Loader,
  MultiSelect,
  Paper,
  Table,
  Text,
  Title,
  Tooltip,
  UnstyledButton,
} from '@mantine/core';

import CustomPagination from '../FilteredRequests/CustomPagination';
import { MdOutlineRemoveRedEye } from 'react-icons/md';

import { showNotification } from '@mantine/notifications';
import useCustomNavigation from '../../../../hooks/useCustomNavigation';
import NoData from '../../../../utils/NoData';
import useDebounce from '../../../../hooks/useDebounce';
import { DatePickerInput } from '@mantine/dates';
import BackButton from '../../../../utils/BackButton';
import { getAllUsersByRoles } from '../../../../api/Services/adminService';

const AdminUsersPage = () => {
  const [dataSource, setDataSource] = useState([]);
  const [loading, setLoading] = useState(true);
  const [limit, setLimit] = useState(10);
  const [offset, setOffset] = useState(0);
  const [totalCount, setTotalCount] = useState(0);
  const [searchTerm, setSearchTerm] = useState('');
  const [role, setRole] = useState([]);
  const [dateRange, setDateRange] = useState([null, null]);

  const debouncedSearchTerm = useDebounce(searchTerm, 500);
  const { goTo } = useCustomNavigation();

  const fetchUsers = () => {
    setLoading(true);

    const params = {
      limit,
      offset,
      ...(searchTerm && { name: searchTerm }),
    };

    if (dateRange && dateRange.length === 2 && dateRange[0] && dateRange[1]) {
      params.date_from = dayjs(dateRange[0]).format('YYYY-MM-DD');
      params.date_to = dayjs(dateRange[1]).format('YYYY-MM-DD');
    }

    getAllUsersByRoles(params)
      .then((response) => {
        setDataSource(response.results);
        setTotalCount(response.count);
        setLoading(false);
      })
      .catch((error) => {
        showNotification({
          title: 'Error fetching users',
          message: error.response?.data?.error || error.message,
        });
        setLoading(false);
      });
  };

  useEffect(() => {
    fetchUsers();
  }, [debouncedSearchTerm, limit, offset, dateRange]);

  const tableHeaders = [
    'User Name',
    'EMAIL',
    'CURRENT ROLE',
    'STATUS',
    'CREATED AT',
    'ACTION',
  ];

  dayjs.extend(advancedFormat);

  const tableBody = (items) => {
    return items.map((item) => [
      <Text>{`${item.forename} ${item.surname}`}</Text>,
      <Text>{item.email}</Text>,
      <Text>{item.type}</Text>,
      <Text>{item.status}</Text>,
      <Text>{dayjs(item.created_at).format('DD MMM YYYY')}</Text>,
      <Flex gap={'xs'} align={'center'} justify={'center'}>
        <Tooltip label={'view'}>
          <UnstyledButton onClick={() => goTo({ to: `${item.id}` })}>
            <MdOutlineRemoveRedEye color='green' />
          </UnstyledButton>
        </Tooltip>
      </Flex>,
    ]);
  };

  // Apply FE filters before building tableData
  const filteredData = dataSource.filter((item) => {
    const fullName = `${item.forename} ${item.surname}`.toLowerCase();
    const matchesName = searchTerm ? fullName.includes(searchTerm.toLowerCase()) : true;

    const matchesRole = role.length > 0 ? role.includes(item.type) : true;

    let matchesDate = true;
    if (dateRange && dateRange[0] && dateRange[1] && item.created_at) {
      const createdAt = dayjs(item.created_at);
      matchesDate =
        createdAt.isAfter(dayjs(dateRange[0]).startOf('day')) &&
        createdAt.isBefore(dayjs(dateRange[1]).endOf('day'));
    }

    return matchesName && matchesRole && matchesDate;
  });

  const tableData = {
    head: tableHeaders,
    body: tableBody(filteredData),
  };

  return (
    <Paper withBorder={false} shadow='none' radius={5} mb={20}>
      <Flex gap={10} py={15} justify={'space-between'}>
        <Title order={2} c={'dark'}>
          All Users
        </Title>
        <BackButton />
      </Flex>

      <Grid py={20} display={'block'} justify='space-between'>
        <Grid.Col span={'content'}>
          <Input
            placeholder='Search User'
            value={searchTerm}
            onChange={(e) => setSearchTerm(e.target.value)}
          />
        </Grid.Col>

        <Grid.Col span={'content'}>
          <Flex gap={'md'}>
            <MultiSelect
              placeholder='Roles'
              data={['admin', 'staff', 'practitioner']}
              value={role}
              onChange={(value) => setRole(value)}
              clearable
              hidePickedOptions
            />
            <DatePickerInput
              type='range'
              placeholder='Pick dates range'
              value={dateRange}
              onChange={setDateRange}
              clearable
            />
          </Flex>
        </Grid.Col>
      </Grid>

      {loading ? (
        <Center style={{ minHeight: '200px' }}>
          <Loader color='blue' type='dots' />
        </Center>
      ) : dataSource.length === 0 ? (
        <NoData message={'No users found.'} />
      ) : (
        <Table.ScrollContainer minWidth={500}>
          <Table
            stickyHeader
            data={tableData}
            highlightOnHover
            striped='even'
          />
        </Table.ScrollContainer>
      )}
      <CustomPagination
        limit={limit}
        offset={offset}
        totalCount={totalCount}
        onLimitChange={(newLimit) => {
          setLimit(newLimit);
          setOffset(0);
        }}
        onPageChange={(newOffset) => setOffset(newOffset)}
      />
    </Paper>
  );
};

export default AdminUsersPage;
