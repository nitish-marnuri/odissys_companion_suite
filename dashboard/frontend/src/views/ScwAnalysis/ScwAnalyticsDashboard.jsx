import React, { useState, useEffect } from 'react';
import {
  Title,
  Text,
  Container,
  Paper,
  Stack,
  SegmentedControl,
  Grid,
} from '@mantine/core';
import { getAnalyticsData } from '../../api/Services/scwAnalysisService';
import SurveyCharts from './SurveyCharts';

const ScwAnalyticsDashboard = () => {
  const [data, setData] = useState(null);
  const [dateRange, setDateRange] = useState('all');

  const fetchAnalytics = async () => {
    const rangeParam = dateRange === 'all' ? null : 'last30days';
    return await getAnalyticsData(rangeParam); 
  };

  useEffect(() => {
    fetchAnalytics().then(setData).catch(() => {});
  }, [dateRange]);

  return (
    <Container size="xl" py="xl">
      <Title order={1} mb="lg">
        Survey Analytics Dashboard
      </Title>

      <Paper withBorder p="md" mb="xl" radius="md" shadow="sm">
        <Stack spacing="sm">
          <Text size="sm" fw={500}>
            Filter by Date Range
          </Text>
          <SegmentedControl
            value={dateRange}
            onChange={setDateRange}
            data={[
              { label: 'All Time', value: 'all' },
              { label: 'Last 30 Days', value: 'last30days' },
            ]}
          />
        </Stack>
      </Paper>

      <Grid gutter="xl">
        <Grid.Col span={12}>
          <SurveyCharts fetchData={fetchAnalytics} initialData={data} />
        </Grid.Col>
      </Grid>
    </Container>
  );
};

export default ScwAnalyticsDashboard;
