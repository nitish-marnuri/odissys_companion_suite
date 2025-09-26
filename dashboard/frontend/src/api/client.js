import axios from 'axios';
import { endpoints } from './endpoints';
import qs from 'qs';

const api = axios.create({
  baseURL: endpoints.BASE_URL,
  paramsSerializer: (params) => qs.stringify(params, { arrayFormat: 'repeat' }),
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
});

// Dev-only: log outgoing requests to diagnose incorrect paths (e.g., /api/authy)
if (import.meta && import.meta.env && import.meta.env.DEV) {
  api.interceptors.request.use((config) => {
    try {
      // Construct a preview of the final URL
      const base = config.baseURL?.replace(/\/$/, '') || '';
      const path = (typeof config.url === 'string' ? config.url : '') || '';
      const full = path.startsWith('http') ? path : `${base}/${path.replace(/^\//, '')}`;
      console.debug('[api] request', { method: (config.method||'GET').toUpperCase(), baseURL: base, url: path, full, params: config.params });
    } catch {
      // Swallow error intentionally
    }
    return config;
  });
  api.interceptors.response.use(
    (resp) => resp,
    (error) => {
      const cfg = error?.config || {};
      const base = cfg.baseURL?.replace(/\/$/, '') || '';
      const path = (typeof cfg.url === 'string' ? cfg.url : '') || '';
      const full = path.startsWith('http') ? path : `${base}/${path.replace(/^\//, '')}`;
      const status = error?.response?.status;
      if (status === 404) {
        console.debug('[api] 404', { full, method: (cfg.method||'GET').toUpperCase(), params: cfg.params, headers: cfg.headers, data: cfg.data, resp: error?.response?.data });
      }
      return Promise.reject(error);
    }
  );
}

// adding auth token
api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('token');
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => Promise.reject(error)
);

// Minimal automatic retry for 429 on idempotent GET requests only
api.interceptors.response.use(
  (resp) => resp,
  async (error) => {
    try {
      const cfg = error?.config || {};
      const status = error?.response?.status;
      if (status === 429 && (cfg.method || 'get').toLowerCase() === 'get') {
        cfg.__retryCount = cfg.__retryCount || 0;
        if (cfg.__retryCount < 2) {
          cfg.__retryCount += 1;
          // Exponential backoff with jitter: 200ms, 400ms
          const delay = 200 * Math.pow(2, cfg.__retryCount - 1) + Math.floor(Math.random() * 50);
          await new Promise((r) => setTimeout(r, delay));
          return api(cfg);
        }
      }
    } catch {
      // Swallow error intentionally
    }
    return Promise.reject(error);
  }
);

export const apiRequest = async ({
  method = 'GET',
  url,
  data = {},
  params = {},
  config = {},
}) => {
  const response = await api({
    method: method.toLowerCase(),
    url,
    data,
    params,
    ...config,
  });
  return response.data;
};

export default api;
