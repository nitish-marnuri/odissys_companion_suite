import api from '../client';

// Django proxy gatekeeper ping endpoint: returns gatekeeper ok + schools if authorised.
// Normalizes to plain JSON object (not Axios response wrapper).
export const gatekeeperPing = async () => {
	const resp = await api.get('auth/gatekeeper/ping/');
	return resp.data; // { message, gatekeeper_schools, ... }
};
