import { useEffect, useState } from 'react';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import api from '../services/apiClient';

export default function useTasks(filters = {}) {
  const [page, setPage] = useState(1);
  const queryClient = useQueryClient();

  useEffect(() => {
    setPage(1);
  }, [filters.status, filters.priority, filters.search]);

  const tasksQuery = useQuery({
    queryKey: ['tasks', { ...filters, page }],
    queryFn: async () => {
      const { data } = await api.get('/tasks', {
        params: {
          ...filters,
          page,
          per_page: filters.per_page || 10,
        },
      });

      return {
        tasks: data.data || [],
        pagination: data.pagination,
      };
    },
  });

  const invalidateTasks = () => {
    queryClient.invalidateQueries({ queryKey: ['tasks'] });
    queryClient.invalidateQueries({ queryKey: ['dashboard'] });
  };

  const createMutation = useMutation({
    mutationFn: async (payload) => (await api.post('/tasks', payload)).data,
    onSuccess: invalidateTasks,
  });

  const updateMutation = useMutation({
    mutationFn: async ({ id, payload }) => (await api.put(`/tasks/${id}`, payload)).data,
    onSuccess: invalidateTasks,
  });

  const deleteMutation = useMutation({
    mutationFn: async (id) => (await api.delete(`/tasks/${id}`)).data,
    onSuccess: invalidateTasks,
  });

  const statusMutation = useMutation({
    mutationFn: async ({ id, status }) => (await api.patch(`/tasks/${id}/status`, { status })).data,
    onSuccess: invalidateTasks,
  });

  return {
    tasks: tasksQuery.data?.tasks || [],
    pagination: tasksQuery.data?.pagination || {
      current_page: 1,
      per_page: 10,
      total: 0,
      last_page: 1,
    },
    loading: tasksQuery.isLoading,
    error: tasksQuery.error?.response?.data?.message || tasksQuery.error?.message || '',
    load: (overrides = {}) => {
      if (overrides.page) {
        setPage(overrides.page);
      }
    },
    create: createMutation.mutateAsync,
    update: (id, payload) => updateMutation.mutateAsync({ id, payload }),
    remove: deleteMutation.mutateAsync,
    updateStatus: (id, status) => statusMutation.mutateAsync({ id, status }),
  };
}
