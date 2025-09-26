import { apiRequest } from '../client';
import { endpoints } from '../endpoints';

// Create new school onboarding request
const createSchoolOnboarding = (data) => {
  return apiRequest({
    method: 'POST',
    url: endpoints.schoolOnboarding,
    data,
  });
};

// Get list of school requests
const getOnboardingRequests = (params = {}) => {
  return apiRequest({
    method: 'GET',
    url: endpoints.schoolOnboardingRequests,
    params, // optional query params (like pagination/filtering)
  });
};

// Get a single school onboarding request by ID
const getOnboardingRequestById = (id) => {
  if (!id) throw new Error("ID is required to fetch a school onboarding request");

  return apiRequest({
    method: 'GET',
    url: `${endpoints.schoolOnboardingBase}/${id}`,
  });
};

// Review a school onboarding request
const reviewSchoolOnboardingRequest = (id, { action, comments }) => {
  if (!id) throw new Error("ID is required to review a school onboarding request");
  if (!action) throw new Error("Action is required (approve, reject, request_changes)");

  return apiRequest({
    method: 'POST',
    url: `${endpoints.schoolOnboardingBase}/${id}/review/`, 
    data: { action, comments },
  });
};

// Upload Excel file of participants
const uploadParticipantsExcel = (file, schoolId) => {
  if (!file) throw new Error("Excel file is required for upload");
  if (!schoolId) throw new Error("school_id is required for upload");

  const formData = new FormData();
  formData.append("file", file);
  formData.append("school_id", schoolId); // 👈 add school_id

  // Pass custom config to override default Content-Type
  return apiRequest({
    method: 'POST',
    url: endpoints.participantUploadExcel,
    data: formData,
    config: {
      headers: {
        // Let axios set correct multipart/form-data boundary
        'Content-Type': undefined,
      },
    },
  });
};

// Get all schools
const getAllSchools = () => {
  return apiRequest({
    method: 'GET',
    url: endpoints.getAllSchools,
  });
};


// Assign or update user role (gatekeeper/DSL) for a school
const updateSchoolUserRole = (data) => {
  if (!data?.user_id || !data?.school_id) {
    throw new Error("Both user_id and school_id are required to update a school user role");
  }

  return apiRequest({
    method: 'PUT',
    url: endpoints.schoolUserUpdate, 
    data,
  });
};

// Fetch users assigned to a specific school
const getUsersBySchool = async (schoolId) => {
  if (!schoolId) throw new Error("schoolId is required to fetch school users");
  return apiRequest({
    method: 'GET',
    url: endpoints.schoolUsersBySchool(schoolId),
  });
};


export {
  createSchoolOnboarding,
  getOnboardingRequests,
  getOnboardingRequestById,
  reviewSchoolOnboardingRequest,
  uploadParticipantsExcel,
  getAllSchools,
  updateSchoolUserRole,
  getUsersBySchool,
};
