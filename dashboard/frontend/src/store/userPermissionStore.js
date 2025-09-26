import {create} from 'zustand';

export const userPermissionStore = create((set) => ({
  permissions: [],
  setPermissions: (permissions) => set({ permissions }),
}));
