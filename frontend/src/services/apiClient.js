import axios from 'axios';
const api = axios.create({
  baseURL: '/api',
  withCredentials: true,
  headers: { Accept: 'application/json' },
});
let csrfToken = null;
export function setCsrfToken(token) {
  csrfToken = token;
}
api.interceptors.request.use((config) => {
  if (['post', 'put', 'patch', 'delete'].includes(config.method) && csrfToken) {
    config.headers['X-CSRF-Token'] = csrfToken;
  }
  return config;
});
api.interceptors.response.use(
  (r) => r,
  (error) => {
    if (error.response?.status === 401) {
      window.dispatchEvent(new Event('auth:expired'));
    }
    return Promise.reject(error);
  }
);
export default api;
