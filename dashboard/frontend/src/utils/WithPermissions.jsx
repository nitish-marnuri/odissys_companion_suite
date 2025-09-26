import { userPermissionStore } from '../store/userPermissionStore';
import React from 'react';

const WithPermission = (WrappedComponent) => {
  return ({ requiredPermission, ...props } = {}) => {
    const permissions = userPermissionStore((state) => state.permissions) || []; ;
    const hasPermission = permissions.includes(requiredPermission);

    if (!hasPermission) {
      return null;
    }
    return React.createElement(WrappedComponent, props || {});
  };
};
export default WithPermission;
