import React from 'react';
import { Navigate, Outlet } from 'react-router-dom';
import useAuth from '../hooks/useAuth';
export default function AdminRoute() {
  const { user, loading } = useAuth();
  if (loading) return <div className="loader">Loading...</div>;
  return user?.role === 'admin' ? <Outlet /> : <Navigate to="/dashboard" replace />;
}
