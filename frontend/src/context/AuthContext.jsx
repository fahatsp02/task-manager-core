import React, { createContext, useEffect, useState } from 'react';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import api, { setCsrfToken } from '../services/apiClient';
export const AuthContext = createContext(null);
export function AuthProvider({ children }) {
  const [error, setError] = useState('');
  const queryClient = useQueryClient();

  const applyAuth = (data) => {
    setUser(data.data);
    setCsrfToken(data.csrf_token || null);
    queryClient.setQueryData(['currentUser'], data.data);
  };

  const [user, setUser] = useState(null);

  const currentUserQuery = useQuery({
    queryKey: ['currentUser'],
    queryFn: async () => {
      const { data } = await api.get('/me');
      setCsrfToken(data.csrf_token || null);
      setUser(data.data);
      return data.data;
    },
    retry: false,
  });

  useEffect(() => {
    const expired = () => setUser(null);
    window.addEventListener('auth:expired', expired);
    return () => window.removeEventListener('auth:expired', expired);
  }, []);

  const loginMutation = useMutation({
    mutationFn: async (credentials) => (await api.post('/login', credentials)).data,
    onSuccess: (data) => {
      setError('');
      applyAuth(data);
    },
    onError: (e) => {
      setError(e.response?.data?.message || 'Unable to sign in');
    },
  });

  const registerMutation = useMutation({
    mutationFn: async (credentials) => (await api.post('/register', credentials)).data,
    onSuccess: (data) => {
      setError('');
      applyAuth(data);
    },
    onError: (e) => {
      setError(e.response?.data?.message || 'Unable to register');
    },
  });

  const logoutMutation = useMutation({
    mutationFn: async () => api.post('/logout'),
    onSuccess: () => {
      setUser(null);
      setCsrfToken(null);
      queryClient.removeQueries({ queryKey: ['currentUser'] });
      queryClient.removeQueries({ queryKey: ['tasks'] });
      queryClient.removeQueries({ queryKey: ['dashboard'] });
    },
  });

  return (
    <AuthContext.Provider
      value={{
        user,
        loading: currentUserQuery.isLoading,
        error,
        login: loginMutation.mutateAsync,
        register: registerMutation.mutateAsync,
        logout: logoutMutation.mutateAsync,
        refresh: currentUserQuery.refetch,
      }}
    >
      {children}
    </AuthContext.Provider>
  );
}
