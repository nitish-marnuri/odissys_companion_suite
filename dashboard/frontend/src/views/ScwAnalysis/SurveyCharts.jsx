import React, { useState, useEffect } from "react";
import {
  Title,
  Text,
  Paper,
  Stack,
  Select,
  Container,
  Group,
  SegmentedControl,
  ThemeIcon,
  Loader,
  Button,
  Alert,
} from "@mantine/core";
import { IconChartBar, IconChartPie, IconAlertCircle } from "@tabler/icons-react";
import {
  PieChart,
  Pie,
  Cell,
  Tooltip,
  Legend,
  BarChart,
  Bar,
  XAxis,
  YAxis,
  CartesianGrid,
} from "recharts";
import { motion } from "framer-motion";

const COLORS = ["#1E90FF", "#28A745", "#FFC107", "#DC3545", "#20C997", "#6F42C1"];
const BAR_COLOR = "#1E90FF";

const SurveyCharts = ({ fetchData, initialData }) => {
  const [data, setData] = useState(initialData || null);
  const [loading, setLoading] = useState(!initialData);
  const [error, setError] = useState(null);
  const [selectedQuestion, setSelectedQuestion] = useState(null);
  const [chartType, setChartType] = useState("pie");

  const loadData = async () => {
    setLoading(true);
    setError(null);
    try {
      const res = await fetchData();
      setData(res);
      if (res?.average_scores?.length) {
        setSelectedQuestion(res.average_scores[0].question);
      }
    } catch (err) {
      setError(err.message || "Failed to load analytics data.");
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    if (!initialData) loadData();
  }, [fetchData]);

  if (loading) {
    return (
      <Container size="md" py="xl" ta="center">
        <Loader size="lg" />
        <Text mt="sm">Loading charts...</Text>
      </Container>
    );
  }

  if (error) {
    return (
      <Container size="md" py="xl">
        <Alert icon={<IconAlertCircle />} color="red" title="Error loading data">
          {error}
        </Alert>
        <Button mt="md" onClick={loadData}>
          Retry
        </Button>
      </Container>
    );
  }

  if (!data || Object.keys(data).length === 0) {
    return (
      <Container size="md" py="xl">
        <Text c="dimmed" ta="center" size="lg">
          No data found for the surveys.
        </Text>
      </Container>
    );
  }

  const selectedQuestionDistribution = data.score_distribution[selectedQuestion] || [];
  const pieData = selectedQuestionDistribution.map((item) => ({
    name: `Score ${item.score}`,
    value: item.count,
  }));
  const selectData = data.average_scores.map((item) => ({
    label: item.question,
    value: item.question,
  }));

  return (
    <Container size="xl" py="xl">
      <Stack spacing="xl">
        {/* Response Distribution */}
        <Paper withBorder p="xl" radius="md" shadow="md" style={{ minHeight: "600px" }}>
          <Title order={2} mb="lg">Response Distribution</Title>
          <Text c="dimmed" mb="md">View how participants rated this specific question.</Text>

          <Select
            label="Select a Question"
            placeholder="Pick one"
            data={selectData}
            value={selectedQuestion}
            onChange={setSelectedQuestion}
            mb="xl"
          />

          <Group position="apart" mb="xl">
            <Text fw={500} size="lg">Choose a chart type</Text>
            <SegmentedControl
              value={chartType}
              onChange={setChartType}
              data={[
                {
                  value: "pie",
                  label: (
                    <Group spacing="xs">
                      <ThemeIcon color="blue" size="sm" radius="xl">
                        <IconChartPie size={12} />
                      </ThemeIcon>
                      <Text size="sm">Pie Chart</Text>
                    </Group>
                  ),
                },
                {
                  value: "bar",
                  label: (
                    <Group spacing="xs">
                      <ThemeIcon color="blue" size="sm" radius="xl">
                        <IconChartBar size={12} />
                      </ThemeIcon>
                      <Text size="sm">Bar Chart</Text>
                    </Group>
                  ),
                },
              ]}
            />
          </Group>

          {selectedQuestion && selectedQuestionDistribution.length > 0 && (
            <>
              <motion.div initial={{ opacity: 0 }} animate={{ opacity: 1 }} transition={{ duration: 0.6 }}>
                {chartType === "pie" && (
                  <PieChart width={600} height={400}>
                    <Pie data={pieData} cx="50%" cy="50%" outerRadius={150} dataKey="value" label>
                      {pieData.map((entry, index) => (
                        <Cell key={`cell-${index}`} fill={COLORS[index % COLORS.length]} />
                      ))}
                    </Pie>
                    <Tooltip formatter={(value, name) => [`${value} responses`, name]} />
                    <Legend />
                  </PieChart>
                )}

                {chartType === "bar" && (
                  <BarChart width={700} height={400} data={selectedQuestionDistribution}>
                    <CartesianGrid strokeDasharray="3 3" />
                    <XAxis dataKey="score" />
                    <YAxis />
                    <Tooltip formatter={(value) => [`${value} responses`, "Count"]} />
                    <Bar dataKey="count" fill={BAR_COLOR} />
                  </BarChart>
                )}
              </motion.div>

              <Text mt="md" c="dimmed" size="sm" ta="center">
                This chart shows how many participants gave each score for the selected question. 
                <br />
              </Text>
            </>
          )}

          {selectedQuestion && selectedQuestionDistribution.length === 0 && (
            <Text c="dimmed" ta="center" mt="md">
              No response data found for this question.
            </Text>
          )}
        </Paper>

        {/* Average Scores */}
        <Paper withBorder p="xl" radius="md" shadow="md" style={{ minHeight: "400px" }}>
          <Title order={2} mb="lg">Average Scores</Title>
          <Text c="dimmed" mb="xl">Overall average score for each question.</Text>

          <motion.div initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.6 }}>
            <BarChart width={800} height={300} data={data.average_scores}>
              <CartesianGrid strokeDasharray="3 3" />
              <XAxis dataKey="question" />
              <YAxis />
              <Tooltip formatter={(value) => value.toFixed(2)} />
              <Bar dataKey="average_score" fill={BAR_COLOR} isAnimationActive />
            </BarChart>
          </motion.div>

          <Text mt="md" c="dimmed" size="sm" ta="center">
            This shows the <b>average score each question received</b>. 
          </Text>
        </Paper>
      </Stack>
    </Container>
  );
};

export default SurveyCharts;
