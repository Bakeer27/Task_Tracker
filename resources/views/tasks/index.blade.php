<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Team Task Tracker</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 min-h-screen font-sans text-slate-800">
    <div
        class="max-w-3xl mx-auto px-4 py-8 sm:py-12"
        x-data="taskTracker()"
        x-init="loadTasks()"
    >
        <header class="mb-8">
            <h1 class="text-3xl font-bold text-slate-900">Team Task Tracker</h1>
            <p class="mt-2 text-slate-600">Create, view, edit, complete, and delete tasks.</p>
        </header>

        {{-- Create / Edit form --}}
        <section class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 sm:p-6 mb-6">
            <h2 class="text-lg font-semibold mb-4" x-text="editingId ? 'Edit task' : 'Create a task'"></h2>
            <form @submit.prevent="editingId ? updateTask() : createTask()" class="space-y-4">
                <div>
                    <label for="title" class="block text-sm font-medium text-slate-700 mb-1">Title</label>
                    <input
                        id="title"
                        type="text"
                        x-model="form.title"
                        class="w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        placeholder="Prepare weekly report"
                    >
                </div>
                <div>
                    <label for="priority" class="block text-sm font-medium text-slate-700 mb-1">Priority</label>
                    <select
                        id="priority"
                        x-model="form.priority"
                        class="w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    >
                        <option value="">Select priority</option>
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                    </select>
                </div>
                <div x-show="editingId" x-cloak>
                    <label for="status" class="block text-sm font-medium text-slate-700 mb-1">Status</label>
                    <select
                        id="status"
                        x-model="form.status"
                        class="w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    >
                        <option value="pending">Pending</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button
                        type="submit"
                        class="inline-flex justify-center items-center px-4 py-2 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700 disabled:opacity-60"
                        :disabled="saving"
                    >
                        <span x-text="saving ? 'Saving…' : (editingId ? 'Update task' : 'Submit')"></span>
                    </button>
                    <button
                        x-show="editingId"
                        x-cloak
                        type="button"
                        @click="cancelEdit()"
                        class="inline-flex justify-center items-center px-4 py-2 rounded-lg border border-slate-300 text-slate-700 font-medium hover:bg-slate-50"
                    >
                        Cancel
                    </button>
                </div>
            </form>
        </section>

        {{-- Messages --}}
        <div
            x-show="successMessage"
            x-cloak
            class="mb-4 rounded-lg bg-green-50 border border-green-200 text-green-800 px-4 py-3 text-sm"
            x-text="successMessage"
        ></div>
        <div
            x-show="errorMessage"
            x-cloak
            class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm"
            x-text="errorMessage"
        ></div>

        {{-- Filter + list --}}
        <section class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                <h2 class="text-lg font-semibold">Tasks</h2>
                <div class="flex items-center gap-2">
                    <label for="filter" class="text-sm text-slate-600">Filter</label>
                    <select
                        id="filter"
                        x-model="filter"
                        @change="loadTasks()"
                        class="rounded-lg border-slate-300 shadow-sm text-sm focus:border-blue-500 focus:ring-blue-500"
                    >
                        <option value="all">All</option>
                        <option value="pending">Pending</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
            </div>

            <div x-show="loading" class="py-8 text-center text-slate-500" x-cloak>
                Loading tasks…
            </div>

            <div x-show="!loading && tasks.length === 0" class="py-8 text-center text-slate-500" x-cloak>
                No tasks found for this filter.
            </div>

            <ul x-show="!loading && tasks.length > 0" class="divide-y divide-slate-100" x-cloak>
                <template x-for="task in tasks" :key="task.id">
                    <li class="py-4 flex flex-col gap-3">
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                            <div>
                                <p class="font-medium text-slate-900" x-text="task.title"></p>
                                <p class="text-sm text-slate-500 mt-1">
                                    <span class="uppercase tracking-wide text-xs font-semibold text-slate-600" x-text="task.priority"></span>
                                    ·
                                    <span x-text="task.status"></span>
                                    ·
                                    <span x-text="formatDate(task.createdAt)"></span>
                                    ·
                                    <span class="text-slate-400" x-text="task.id"></span>
                                </p>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <button
                                    type="button"
                                    @click="viewTask(task.id)"
                                    class="px-3 py-1.5 rounded-lg border border-slate-300 text-sm font-medium hover:bg-slate-50"
                                >
                                    View
                                </button>
                                <button
                                    type="button"
                                    @click="startEdit(task)"
                                    class="px-3 py-1.5 rounded-lg border border-slate-300 text-sm font-medium hover:bg-slate-50"
                                >
                                    Edit
                                </button>
                                <button
                                    x-show="task.status === 'pending'"
                                    type="button"
                                    @click="completeTask(task.id)"
                                    class="px-3 py-1.5 rounded-lg border border-slate-300 text-sm font-medium hover:bg-slate-50"
                                    :disabled="busyId === task.id"
                                >
                                    <span x-text="busyId === task.id ? 'Updating…' : 'Mark completed'"></span>
                                </button>
                                <button
                                    type="button"
                                    @click="deleteTask(task.id)"
                                    class="px-3 py-1.5 rounded-lg border border-red-300 text-red-700 text-sm font-medium hover:bg-red-50"
                                    :disabled="busyId === task.id"
                                >
                                    Delete
                                </button>
                            </div>
                        </div>
                    </li>
                </template>
            </ul>
        </section>

        {{-- View modal --}}
        <div
            x-show="selectedTask"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4"
            @keydown.escape.window="selectedTask = null"
        >
            <div class="bg-white rounded-xl shadow-lg max-w-md w-full p-6" @click.outside="selectedTask = null">
                <h3 class="text-lg font-semibold mb-4">Task details</h3>
                <template x-if="selectedTask">
                    <dl class="space-y-2 text-sm">
                        <div><dt class="text-slate-500">ID</dt><dd class="font-medium" x-text="selectedTask.id"></dd></div>
                        <div><dt class="text-slate-500">Title</dt><dd class="font-medium" x-text="selectedTask.title"></dd></div>
                        <div><dt class="text-slate-500">Priority</dt><dd class="font-medium capitalize" x-text="selectedTask.priority"></dd></div>
                        <div><dt class="text-slate-500">Status</dt><dd class="font-medium" x-text="selectedTask.status"></dd></div>
                        <div><dt class="text-slate-500">Created</dt><dd class="font-medium" x-text="formatDate(selectedTask.createdAt)"></dd></div>
                    </dl>
                </template>
                <button
                    type="button"
                    class="mt-6 w-full px-4 py-2 rounded-lg border border-slate-300 hover:bg-slate-50"
                    @click="selectedTask = null"
                >
                    Close
                </button>
            </div>
        </div>
    </div>

    <style>[x-cloak]{display:none!important}</style>

    <script>
        function taskTracker() {
            return {
                tasks: [],
                filter: 'all',
                loading: false,
                saving: false,
                busyId: null,
                editingId: null,
                selectedTask: null,
                errorMessage: '',
                successMessage: '',
                form: { title: '', priority: '', status: 'pending' },

                async loadTasks() {
                    this.loading = true;
                    this.errorMessage = '';
                    try {
                        const query = this.filter === 'all' ? '' : `?status=${this.filter}`;
                        const res = await fetch(`/api/tasks${query}`);
                        const json = await res.json();
                        if (!res.ok) {
                            throw new Error(json.error?.message || 'Failed to load tasks');
                        }
                        this.tasks = json.data || [];
                    } catch (err) {
                        this.errorMessage = err.message || 'Failed to load tasks';
                        this.tasks = [];
                    } finally {
                        this.loading = false;
                    }
                },

                async createTask() {
                    this.saving = true;
                    this.errorMessage = '';
                    this.successMessage = '';
                    try {
                        const res = await fetch('/api/tasks', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({
                                title: this.form.title,
                                priority: this.form.priority,
                            }),
                        });
                        const json = await res.json();
                        if (!res.ok) {
                            throw new Error(json.error?.message || 'Could not create task');
                        }
                        this.resetForm();
                        this.successMessage = 'Task created successfully';
                        await this.loadTasks();
                    } catch (err) {
                        this.errorMessage = err.message || 'Could not create task';
                    } finally {
                        this.saving = false;
                    }
                },

                async viewTask(id) {
                    this.errorMessage = '';
                    try {
                        const res = await fetch(`/api/tasks/${id}`, {
                            headers: { 'Accept': 'application/json' },
                        });
                        const json = await res.json();
                        if (!res.ok) {
                            throw new Error(json.error?.message || 'Could not load task');
                        }
                        this.selectedTask = json.data;
                    } catch (err) {
                        this.errorMessage = err.message || 'Could not load task';
                    }
                },

                startEdit(task) {
                    this.editingId = task.id;
                    this.form = {
                        title: task.title,
                        priority: task.priority,
                        status: task.status,
                    };
                    this.successMessage = '';
                    this.errorMessage = '';
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                },

                cancelEdit() {
                    this.editingId = null;
                    this.resetForm();
                },

                resetForm() {
                    this.form = { title: '', priority: '', status: 'pending' };
                    this.editingId = null;
                },

                async updateTask() {
                    this.saving = true;
                    this.errorMessage = '';
                    this.successMessage = '';
                    try {
                        const res = await fetch(`/api/tasks/${this.editingId}`, {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({
                                title: this.form.title,
                                priority: this.form.priority,
                                status: this.form.status,
                            }),
                        });
                        const json = await res.json();
                        if (!res.ok) {
                            throw new Error(json.error?.message || 'Could not update task');
                        }
                        this.resetForm();
                        this.successMessage = 'Task updated successfully';
                        await this.loadTasks();
                    } catch (err) {
                        this.errorMessage = err.message || 'Could not update task';
                    } finally {
                        this.saving = false;
                    }
                },

                async completeTask(id) {
                    this.busyId = id;
                    this.errorMessage = '';
                    this.successMessage = '';
                    try {
                        const res = await fetch(`/api/tasks/${id}/status`, {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({ status: 'completed' }),
                        });
                        const json = await res.json();
                        if (!res.ok) {
                            throw new Error(json.error?.message || 'Could not update task');
                        }
                        this.successMessage = 'Task marked as completed';
                        await this.loadTasks();
                    } catch (err) {
                        this.errorMessage = err.message || 'Could not update task';
                    } finally {
                        this.busyId = null;
                    }
                },

                async deleteTask(id) {
                    if (!confirm('Delete this task?')) {
                        return;
                    }
                    this.busyId = id;
                    this.errorMessage = '';
                    this.successMessage = '';
                    try {
                        const res = await fetch(`/api/tasks/${id}`, {
                            method: 'DELETE',
                            headers: { 'Accept': 'application/json' },
                        });
                        const json = await res.json();
                        if (!res.ok) {
                            throw new Error(json.error?.message || 'Could not delete task');
                        }
                        if (this.editingId === id) {
                            this.resetForm();
                        }
                        this.successMessage = 'Task deleted successfully';
                        await this.loadTasks();
                    } catch (err) {
                        this.errorMessage = err.message || 'Could not delete task';
                    } finally {
                        this.busyId = null;
                    }
                },

                formatDate(iso) {
                    if (!iso) return '';
                    try {
                        return new Date(iso).toLocaleString();
                    } catch {
                        return iso;
                    }
                },
            };
        }
    </script>
</body>
</html>
