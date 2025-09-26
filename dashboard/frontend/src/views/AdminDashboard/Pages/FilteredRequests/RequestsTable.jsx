import React, { ReactNode, useEffect, useState } from 'react';
import dayjs from 'dayjs';
import advancedFormat from 'dayjs/plugin/advancedFormat';
import './filteredRequests.css';
import {
  Button,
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

import CustomPagination from './CustomPagination';
import { MdOutlineRemoveRedEye } from 'react-icons/md';
import { useParams } from 'react-router-dom';

import { showNotification } from '@mantine/notifications';
import useCustomNavigation from '../../../../hooks/useCustomNavigation';
import NoData from '../../../../utils/NoData';
import { getOnboardingRequests } from '../../../../api/Services/schoolService';
import useDebounce from '../../../../hooks/useDebounce';
import { DatePickerInput } from '@mantine/dates';
import BackButton from '../../../../utils/BackButton';

const RequestTable = () => {
  const [dataSource, setDataSource] = useState([]);
  const [loading, setLoading] = useState(true);
  const [limit, setLimit] = useState(10);
  const [offset, setOffset] = useState(0);
  const [totalCount, setTotalCount] = useState(0);
  const [searchTerm, setSearchTerm] = useState('');
  const [sector, setSector] = useState([]);
  const [dateRange, setDateRange] = useState([null, null]);

  const debouncedSearchTerm = useDebounce(searchTerm, 500);
  const { status } = useParams();
  const { goTo } = useCustomNavigation();

  const fetchRequests = () => {
    setLoading(true);

    const params = {
      status: status ? status.toUpperCase() : undefined,
      limit,
      offset,
      ...(searchTerm && { name: searchTerm }),
      ...(sector && { sector }),
    };

    if (dateRange && dateRange.length === 2 && dateRange[0] && dateRange[1]) {
      params.date_from = dayjs(dateRange[0]).format('YYYY-MM-DD');
      params.date_to = dayjs(dateRange[1]).format('YYYY-MM-DD');
    }

    getOnboardingRequests(params)
      .then((response) => {
        setDataSource(response.results);
        setTotalCount(response.count);
        setLoading(false);
      })
      .catch((error) => {
        showNotification({
          title: 'Error fetching Requests',
          message: error.response?.data?.error || error.message,
        });
        setLoading(false);
      });
  };

  useEffect(() => {
    fetchRequests();
  }, [status, debouncedSearchTerm, limit, offset, sector, dateRange]);

  const tableHeaders = [
    'SCHOOL NAME',
    'EMAIL',
    'SECTOR',
    'POSTCODE',
    'REQUEST DATE',
    'ACTION',
  ];

  dayjs.extend(advancedFormat);

  const tableBody = (items) => {
    return items.map((item) => [
      <Text> {item.name} </Text>,
      <Text> {item.emails} </Text>,
      <Text> {item.sector} </Text>,
      <Text> {item.postcode} </Text>,
      <Text> {dayjs(item.created_at).format('Do MMMM YYYY')} </Text>,
      <Flex gap={'xs'} align={'center'} justify={'center'}>
        <Tooltip label={'view'}>
          <UnstyledButton onClick={() => goTo({ to: `${item.id}` })}>
            <MdOutlineRemoveRedEye color='green' />
          </UnstyledButton>
        </Tooltip>
      </Flex>,
    ]);
  };

  const tableData = {
    head: tableHeaders,
    body: tableBody(dataSource),
  };

  return (
    <Paper withBorder={false} shadow='none' radius={5} mb={20}>
      <Flex gap={10} py={15} justify={'space-between'}>
        <Title order={2} c={'dark'}>
          {status
            ? `${status.charAt(0).toUpperCase() + status.slice(1)} Requests`
            : 'All Onboarding Requests'}
        </Title>
        <BackButton />
      </Flex>

      <Grid py={20} display={'block'} justify='space-between'>
        <Grid.Col span={'content'}>
          <Input
            placeholder='Search  School'
            value={searchTerm}
            onChange={(e) => setSearchTerm(e.target.value)}
          />
        </Grid.Col>

        <Grid.Col span={'content'}>
          <Flex gap={'md'}>
            <MultiSelect
              placeholder='Sector'
              data={[
                'Middle',
                'Nursery',
                'Primary',
                'Secondary',
                'Special',
                'Not Applicable',
              ]}
              value={sector}
              onChange={(value) => setSector(value)}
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
        <NoData message={`No ${status} onboarding requests found.`} />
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
          setOffset(0); // Reset to first page
        }}
        onPageChange={(newOffset) => setOffset(newOffset)}
      />
    </Paper>
  );
};

export default RequestTable;
