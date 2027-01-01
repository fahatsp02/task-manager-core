import React, { useState } from 'react';
import useAuth from '../../hooks/useAuth';
import useTasks from '../../hooks/useTasks';
import useDashboard from '../../hooks/useDashboard';
export default function DashboardPage() {
  const { user, logout } = useAuth();
  const [filters, setFilters] = useState({ status: '', priority: '', search: '' });
  const [form, setForm] = useState({
    title: '',
    description: '',
    status: 'todo',
    priority: 'medium',
    due_date: '',
  });
  const [editing, setEditing] = useState(null);
  const [formError, setFormError] = useState('');
  const taskApi = useTasks(filters);
  const dashboardQuery = useDashboard();
  const stats = dashboardQuery.data;
  const submit = async (e) => {
    e.preventDefault();
    setFormError('');

    if (!form.title.trim()) {
      setFormError('Title is required.');
      return;
    }

    if (form.description.length > 2000) {
      setFormError('Description must not exceed 2000 characters.');
      return;
    }

    try {
      if (editing) {
        await taskApi.update(editing, form);
      } else {
        await taskApi.create(form);
      }

      setForm({ title: '', description: '', status: 'todo', priority: 'medium', due_date: '' });
      setEditing(null);
      await taskApi.load();
    } catch (error) {
      setFormError(error.response?.data?.message || 'Unable to save the task.');
    }
  };
  const edit = (t) => {
    setEditing(t.id);
    setForm({
      title: t.title,
      description: t.description || '',
      status: t.status,
      priority: t.priority,
      due_date: t.due_date || '',
    });
  };
  const remove = async (t) => {
    if (confirm(`Delete "${t.title}"?`)) {
      await taskApi.remove(t.id);
      await taskApi.load();
    }
  };
  return (
    <div className="app-shell">
      <aside>
        <div className="brand">Task Manager</div>
        <nav>
          <a className="active">Dashboard</a>
        </nav>
      </aside>
      <main>
        <header>
          <div>
            <strong>{user?.name}</strong>
            <span>{user?.role}</span>
          </div>
          <button className="button secondary" onClick={logout}>
            Logout
          </button>
        </header>
        <section className="content">
          <div className="stats">
            {[
              ['Total', stats?.total],
              ['Todo', stats?.todo],
              ['In progress', stats?.['in-progress']],
              ['Done', stats?.done],
              ['Overdue', stats?.overdue],
            ].map(([label, value]) => (
              <div className="stat" key={label}>
                <span>{label}</span>
                <strong>{value ?? 0}</strong>
              </div>
            ))}
          </div>
          <div className="layout">
            <form className="card task-form" onSubmit={submit}>
              <h2>{editing ? 'Edit task' : 'Create task'}</h2>
              {formError && <p className="alert">{formError}</p>}
              <label>
                Title
                <input
                  required
                  maxLength={255}
                  value={form.title}
                  onChange={(e) => setForm({ ...form, title: e.target.value })}
                />
              </label>
              <label>
                Description
                <textarea
                  maxLength={2000}
                  value={form.description}
                  onChange={(e) => setForm({ ...form, description: e.target.value })}
                />
              </label>
              <div className="grid">
                <label>
                  Status
                  <select
                    value={form.status}
                    onChange={(e) => setForm({ ...form, status: e.target.value })}
                  >
                    <option>todo</option>
                    <option>in-progress</option>
                    <option>done</option>
                  </select>
                </label>
                <label>
                  Priority
                  <select
                    value={form.priority}
                    onChange={(e) => setForm({ ...form, priority: e.target.value })}
                  >
                    <option>low</option>
                    <option>medium</option>
                    <option>high</option>
                  </select>
                </label>
              </div>
              <label>
                Due date
                <input
                  type="date"
                  value={form.due_date}
                  onChange={(e) => setForm({ ...form, due_date: e.target.value })}
                />
              </label>
              <button className="button primary" type="submit">
                {editing ? 'Update' : 'Create'}
              </button>
            </form>
            <section className="card">
              <div className="filters">
                <input
                  placeholder="Search"
                  value={filters.search}
                  onChange={(e) => setFilters({ ...filters, search: e.target.value })}
                />
                <select
                  value={filters.status}
                  onChange={(e) => setFilters({ ...filters, status: e.target.value })}
                >
                  <option value="">All statuses</option>
                  <option>todo</option>
                  <option>in-progress</option>
                  <option>done</option>
                </select>
                <select
                  value={filters.priority}
                  onChange={(e) => setFilters({ ...filters, priority: e.target.value })}
                >
                  <option value="">All priorities</option>
                  <option>low</option>
                  <option>medium</option>
                  <option>high</option>
                </select>
              </div>
              {taskApi.loading ? (
                <p>Loading...</p>
              ) : taskApi.error ? (
                <p className="alert">{taskApi.error}</p>
              ) : taskApi.tasks.length ? (
                <table>
                  <thead>
                    <tr>
                      <th>Task</th>
                      <th>Status</th>
                      <th>Priority</th>
                      <th>Due</th>
                      <th></th>
                    </tr>
                  </thead>
                  <tbody>
                    {taskApi.tasks.map((t) => (
                      <tr key={t.id}>
                        <td>
                          <strong>{t.title}</strong>
                          {t.user && user.role === 'admin' && <small>{t.user.name}</small>}
                        </td>
                        <td>
                          <select
                            value={t.status}
                            onChange={(e) =>
                              taskApi.updateStatus(t.id, e.target.value).then(taskApi.load)
                            }
                          >
                            <option>todo</option>
                            <option>in-progress</option>
                            <option>done</option>
                          </select>
                        </td>
                        <td>{t.priority}</td>
                        <td>{t.due_date || '—'}</td>
                        <td>
                          <button className="text" onClick={() => edit(t)}>
                            Edit
                          </button>
                          <button className="text danger" onClick={() => remove(t)}>
                            Delete
                          </button>
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              ) : (
                <div className="empty">No tasks found</div>
              )}
              {taskApi.pagination.total > 0 && (
                <div className="pagination">
                  <button
                    className="button secondary"
                    type="button"
                    disabled={taskApi.pagination.current_page <= 1}
                    onClick={() => taskApi.load({ page: taskApi.pagination.current_page - 1 })}
                  >
                    Previous
                  </button>
                  <span>
                    Page {taskApi.pagination.current_page} of {taskApi.pagination.last_page}
                  </span>
                  <button
                    className="button secondary"
                    type="button"
                    disabled={taskApi.pagination.current_page >= taskApi.pagination.last_page}
                    onClick={() => taskApi.load({ page: taskApi.pagination.current_page + 1 })}
                  >
                    Next
                  </button>
                </div>
              )}
            </section>
          </div>
        </section>
      </main>
    </div>
  );
}
