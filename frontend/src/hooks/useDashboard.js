import { useQuery } from '@tanstack/react-query';
import api from '../services/apiClient';

export default function useDashboard() {
  return useQuery({
    queryKey: ['dashboard'],
    queryFn: async () => {
      const { data } = await api.get('/dashboard');
      return data;
    },
  });
}
