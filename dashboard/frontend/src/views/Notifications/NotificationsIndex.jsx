import React, { useEffect, useState } from "react";
import {
  Container,
  Title,
  Paper,
  Text,
  Badge,
  Group,
  Button,
  Loader,
  Alert,
  Center,
  Stack,
  Flex,
  Box
} from "@mantine/core";
import {
  IconChecks,
  IconX,
  IconCircleFilled,
  IconSchool,
} from "@tabler/icons-react"; // Mantine recommends @tabler/icons-react for icons
import { getNotifications, markNotificationRead } from "../../api/Services/notificationService";

const NotificationsIndex = () => {
  const [notifications, setNotifications] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  // Fetch notifications from backend
  const fetchNotifications = async () => {
    try {
      const response = await getNotifications();
      // Sort notifications by read status (unread first) and then by creation date (newest first)
      const sortedNotifications = response.sort((a, b) => {
        if (a.is_read === b.is_read) {
          return new Date(b.created_at) - new Date(a.created_at);
        }
        return a.is_read ? 1 : -1;
      });
      setNotifications(sortedNotifications);
    } catch (err) {
      setError("Failed to load notifications. Please try again.");
      console.error("Error fetching notifications:", err);
    } finally {
      setLoading(false);
    }
  };

  // Mark notification as read
  const markAsRead = async (id) => {
    try {
      await markNotificationRead(id);
      setNotifications((prev) =>
        prev.map((notif) =>
          notif.id === id ? { ...notif, is_read: true } : notif
        ).sort((a, b) => {
          if (a.is_read === b.is_read) {
            return new Date(b.created_at) - new Date(a.created_at);
          }
          return a.is_read ? 1 : -1;
        })
      );
    } catch (err) {
      console.error("Error marking as read:", err);
      // Optionally, show a temporary error message to the user
    }
  };

  useEffect(() => {
    fetchNotifications();
  }, []);

  if (loading) {
    return (
      <Center style={{ height: "60vh" }}>
        <Loader size="lg" />
      </Center>
    );
  }

  if (error) {
    return (
      <Container size="sm" mt="xl">
        <Alert title="Error loading notifications" color="red">
          {error}
        </Alert>
      </Container>
    );
  }

  return (
    <Container size="md" py="xl">
      <Title order={2} ta="center" mb="lg">
        Your Notifications
      </Title>

      {notifications.length === 0 ? (
        <Paper shadow="sm" p="md" withBorder>
          <Text ta="center" c="dimmed">
            You have no new notifications at the moment.
          </Text>
        </Paper>
      ) : (
        <Stack spacing="md">
          {notifications.map((notif) => (
            <Paper
              key={notif.id}
              shadow="sm"
              p="md"
              radius="md"
              withBorder
              style={{
                backgroundColor: notif.is_read
                  ? "var(--mantine-color-gray-0)"
                  : notif.notification_type === "approved"
                  ? "var(--mantine-color-green-0)"
                  : "var(--mantine-color-red-0)",
                borderColor: notif.is_read
                  ? "var(--mantine-color-gray-2)"
                  : notif.notification_type === "approved"
                  ? "var(--mantine-color-green-2)"
                  : "var(--mantine-color-red-2)",
              }}
            >
              <Group justify="space-between" align="flex-start" wrap="nowrap">
                <Group align="flex-start" wrap="nowrap">
                  {notif.is_read ? (
                    <Box c="gray.4" pt={4}>
                      <IconCircleFilled size={18} />
                    </Box>
                  ) : notif.notification_type === "approved" ? (
                    <Box c="green.6" pt={4}>
                      <IconChecks size={24} />
                    </Box>
                  ) : (
                    <Box c="red.6" pt={4}>
                      <IconX size={24} />
                    </Box>
                  )}
                  <Box>
                    <Text fw={600} size="lg">
                      {notif.title}
                      {!notif.is_read && (
                        <Badge variant="light" color="blue" ml="sm">
                          New
                        </Badge>
                      )}
                    </Text>
                    <Text c="dimmed" mt={4}>
                      {notif.message}
                    </Text>

                    {notif.notification_type === "approved" && notif.school_id && (
                      <Text
                        component="a"
                        href={`/schools/${notif.school_id}/manage`}
                        c="blue"
                        style={{ textDecoration: "underline" }}
                        mt="xs"
                      >
                        Go to school management
                      </Text>
                    )}
                    {notif.notification_type === "rejected" && notif.reason && (
                      <Text c="red" mt="xs" fw={500}>
                        Reason: {notif.reason}
                      </Text>
                    )}
                    <Text size="xs" c="dimmed" mt="md">
                      {new Date(notif.created_at).toLocaleString()}
                    </Text>
                  </Box>
                </Group>

                {!notif.is_read && (
                  <Button
                    onClick={() => markAsRead(notif.id)}
                    variant="filled"
                    color="blue"
                    size="xs"
                  >
                    Mark as Read
                  </Button>
                )}
              </Group>
            </Paper>
          ))}
        </Stack>
      )}
    </Container>
  );
};

export default NotificationsIndex;