import {
  Container,
  Paper,
  Title,
  Text,
  Select,
  Button,
  Group,
  FileInput,
  Loader,
  Center,
  Modal,
} from '@mantine/core';
import { useState, useEffect } from 'react';
import { showNotification } from '@mantine/notifications';
import { FcDownload } from 'react-icons/fc';
import useCustomNavigation from '../../../hooks/useCustomNavigation';
import { getAllSchools, uploadParticipantsExcel } from '../../../api/Services/schoolService';
import { getFullUserInfo } from '../../../api/Services/authService';
import './BulkParticipantsUpload.css';

const BulkParticipantsUpload = () => {
  const { goTo } = useCustomNavigation();
  const [schools, setSchools] = useState([]);
  const [selectedSchool, setSelectedSchool] = useState(null);
  const [schoolError, setSchoolError] = useState(null);
  const [file, setFile] = useState(null);
  const [fileError, setFileError] = useState(null);
  const [loading, setLoading] = useState(false);
  const [user, setUser] = useState(null);
  const [canUpload, setCanUpload] = useState(false);
  const [checkingUser, setCheckingUser] = useState(true);
  const [confirmOpen, setConfirmOpen] = useState(false);

  useEffect(() => {
    const fetchSchools = async () => {
      try {
        const currentUser = await getFullUserInfo();
        setUser(currentUser);

        if (currentUser.type === 'admin') {
          const res = await getAllSchools();
          setSchools(res.map((s) => ({
            label: s.name,
            value: String(s.id),
          })));
          setCanUpload(true);
        } else {
          // Only include schools where user is a gatekeeper
          const gatekeeperSchools = (currentUser.schools || []).filter(s => s.is_gatekeeper);
          if (currentUser.has_schools && gatekeeperSchools.length > 0) {
            setSchools(gatekeeperSchools.map(s => ({
              label: s.name,
              value: String(s.school_id),
            })));
            setCanUpload(true);
          } else {
            setCanUpload(false);
          }
        }
      } catch (err) {
        console.error('Error fetching schools:', err);
        showNotification({
          title: 'Error',
          message: 'Failed to load schools list',
          color: 'red',
        });
      } finally {
        setCheckingUser(false);
      }
    };
    fetchSchools();
  }, []);

  const handleFileChange = (uploadedFile) => {
    if (!uploadedFile) {
      setFile(null);
      setFileError('Please upload an Excel (.xlsx) file');
      return;
    }

    const allowedExtensions = ['xlsx'];
    const fileExtension = uploadedFile.name.split('.').pop().toLowerCase();

    if (!allowedExtensions.includes(fileExtension)) {
      setFile(null);
      setFileError('Only Excel (.xlsx) files are allowed');
    } else {
      setFile(uploadedFile);
      setFileError(null);
    }
  };

  const handlePreSubmit = () => {
    let hasError = false;

    if (!selectedSchool) {
      setSchoolError('Please select a school');
      hasError = true;
    } else {
      setSchoolError(null);
    }

    if (!file) {
      setFileError('Please upload an Excel (.xlsx) file');
      hasError = true;
    }

    if (hasError) return;

    setConfirmOpen(true); // Show confirmation modal
  };

  const handleSubmit = async () => {
    setConfirmOpen(false);
    setLoading(true);
    try {
      await uploadParticipantsExcel(file, selectedSchool);

      showNotification({
        title: 'Success',
        message: 'Participants uploaded successfully!',
        color: 'green',
      });
      goTo({ to: '/school' });
    } catch (error) {
      // Handle backend validation errors
      if (error.response?.status === 422) {
        const duplicateErrors = error.response.data?.results || [];
        const duplicateMessage = duplicateErrors
          .filter((r) => r.status === 'failed')
          .map((r) => `Row ${r.row}: ${r.error?.duplicate || r.error?.message || 'Duplicate entry'}`)
          .join('\n');

        showNotification({
          title: 'Duplicate Entries',
          message: duplicateMessage || 'Some participants are duplicates',
          color: 'red',
        });
      } else if (error.response?.status === 400) {
        showNotification({
          title: 'Upload Failed',
          message: error.response.data?.message || 'Invalid data in file',
          color: 'red',
        });
      } else {
        showNotification({
          title: 'Upload Failed',
          message: error.message || 'Something went wrong',
          color: 'red',
        });
      }
    } finally {
      setLoading(false);
    }
  };

  if (checkingUser) {
    return (
      <Center style={{ height: '100vh' }}>
        <Loader size="xl" variant="dots" />
      </Center>
    );
  }

  if (user && !canUpload) {
    return (
      <Container className="bulk-upload-container">
        <Title className="bulk-upload-title">Bulk Participant Upload</Title>
        <Text c="red" mt="md">
          Sorry! You are not part of any school with gatekeeper access. Get assigned to be able
          to add participants.
        </Text>
      </Container>
    );
  }

  return (
    <Container className="bulk-upload-container">
      <Title className="bulk-upload-title">Bulk Participant Upload</Title>
      <Text className="bulk-upload-subtitle">
        Select a school, download the template, and upload filled participant data
      </Text>

      <Paper withBorder shadow="md" radius="md" className="bulk-upload-paper">
        <Select
          label="Select School"
          placeholder="Choose a school"
          data={schools}
          value={selectedSchool}
          onChange={setSelectedSchool}
          required
          error={schoolError}
        />

        <Group className="bulk-upload-group">
          <Button
            component="a"
            href="/templates/Participant_template.xlsx"
            download="Participant_template.xlsx"
            leftSection={<FcDownload size={20} />}
          >
            Download Template
          </Button>
        </Group>

        <FileInput
          label="Upload Completed Excel"
          placeholder="Upload .xlsx file"
          accept=".xlsx"
          value={file}
          onChange={handleFileChange}
          mt="md"
          required
          error={fileError}
        />

        <Group className="bulk-upload-group-right">
          <Button onClick={handlePreSubmit} loading={loading}>
            Upload
          </Button>
        </Group>
      </Paper>

      <Modal opened={confirmOpen} onClose={() => setConfirmOpen(false)} title="Confirm Upload" centered>
        <Text>
          Are you sure you want to upload participants for{' '}
          <b>{schools.find((s) => s.value === selectedSchool)?.label}</b>?
        </Text>
        <Group mt="md" position="right">
          <Button variant="default" onClick={() => setConfirmOpen(false)}>
            Cancel
          </Button>
          <Button color="blue" onClick={handleSubmit} loading={loading}>
            Yes, Upload
          </Button>
        </Group>
      </Modal>
    </Container>
  );
};

export default BulkParticipantsUpload;