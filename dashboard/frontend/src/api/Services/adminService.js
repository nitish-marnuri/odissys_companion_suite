import  { apiRequest } from '../client';
import { endpoints } from '../endpoints';

const getAllRoles = (id) => {
  return apiRequest({
    method: 'GET',
    url: endpoints.allRoles,

    params: { id },
  });
};

const getAllPermissions = () => {
  return apiRequest({
    method: 'GET',
    url: endpoints.allPermissions,
  });
};

const updatePermissionsForRole = (id, updatedPermissions) => {
  return apiRequest({
    method: 'POST',
    url: endpoints.addPermissions(id),
    data: { updatedPermissions },
  });
};

const getAllUsersByRoles = () => {
  return apiRequest({
    method: 'GET',
    url: endpoints.allUsersByRole,
  });
};

const createRole = (data) => {
  return apiRequest({
    method: 'POST',
    url: endpoints.createRole,
    data,
  });
};

const updateRole = (id, data) => {
  return apiRequest({
    method: 'PUT',
    url: endpoints.changePartialRole(id),
    data,
  });
};

const deleteRole = (id) => {
  return apiRequest({
    method: 'DELETE',
    url: endpoints.deleteRole(id),
  });
};

const getRole = (id) => {
  return apiRequest({
    method: 'GET',
    url: endpoints.getRole(id),
  });
};

const createUserRequest = (data) => {
  return apiRequest({
    method: 'POST',
    url: endpoints.userRequest,
    data,
  });
};

const getAllUserRequests = (params) => {
  return apiRequest({
    method: 'GET',
    url: endpoints.userRequest,
    params,
  });
};

const tempGetSchools = () => {
  return apiRequest({
    method: 'GET',
    url: endpoints.tempSchool,
  });
};

const getUserRequest = (id) => {
  return apiRequest({
    method: 'GET',
    url: endpoints.getUserRequest(id),
  });
};

const approveUserRequest = (id) => {
  return apiRequest({
    method: 'PATCH',
    url: endpoints.approveRequest(id),
  });
};

const rejectUserRequest = (id) => {
  return apiRequest({
    method: 'PATCH',
    url: endpoints.rejectRequest(id),
  });
};

const completeRegistration = (data) => {
  return apiRequest({
    method: 'POST',
    url: endpoints.completeRegistration,
    data,
  });
};

export {
  getAllRoles,
  getAllPermissions,
  updatePermissionsForRole,
  getAllUsersByRoles,
  createRole,
  updateRole,
  deleteRole,
  getRole,
  createUserRequest,
  getAllUserRequests,
  tempGetSchools,
  getUserRequest,
  approveUserRequest,
  rejectUserRequest,
  completeRegistration,
};
