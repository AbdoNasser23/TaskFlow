
@extends('Layout.app')

@section('title', 'My Tasks')

@section('content')

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center
        justify-between gap-4 mb-8">

        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">
                My Tasks
            </h1>

            <p class="text-slate-500 mt-2 text-sm">
                Manage and organize your daily tasks.
            </p>
        </div>

        <a href="{{ route('tasks.create') }}"
            class="inline-flex items-center justify-center gap-2
            bg-primary hover:bg-blue-700 text-white
            px-5 py-3 rounded-lg font-semibold
            text-sm transition shadow-sm">

            <span class="text-lg">+</span>
            Create Task
        </a>

    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">

        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <p class="text-sm text-slate-500">Total Tasks</p>
            <h2 class="text-2xl font-bold mt-2">
                {{ $tasks->total() }}
            </h2>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <p class="text-sm text-slate-500">In Progress</p>
            <h2 class="text-2xl font-bold text-blue-600 mt-2">
                {{ $tasks->getCollection()->where('status', 'in_progress')->count() }}
            </h2>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200">
            <p class="text-sm text-slate-500">Completed</p>
            <h2 class="text-2xl font-bold text-green-600 mt-2">
                {{ $tasks->getCollection()->where('status', 'completed')->count() }}
            </h2>
        </div>

    </div>

    <!-- Tasks Table -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">

        <div class="p-5 border-b border-slate-200">
            <h2 class="font-bold text-lg">Tasks List</h2>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4">Title</th>
                        <th class="px-6 py-4">Description</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Due Date</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($tasks as $task)

                        <tr class="hover:bg-slate-50 transition">

                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ $task->title }}
                            </td>

                            <td class="px-6 py-4 text-slate-500 max-w-xs">
                                <p class="truncate">
                                    {{ $task->description }}
                                </p>
                            </td>

                            <td class="px-6 py-4">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-700',
                                        'in_progress' => 'bg-blue-100 text-blue-700',
                                        'completed' => 'bg-green-100 text-green-700',
                                    ];
                                @endphp

                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $statusColors[$task->status] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-slate-500 whitespace-nowrap">
                                {{ $task->due_date?->format('M d, Y') ?? 'No date' }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-3">

                                    <a href="{{ route('tasks.show', $task) }}"
                                        class="text-blue-600 hover:text-blue-800 font-medium">
                                        Show
                                    </a>

                                    <a href="{{ route('tasks.edit', $task) }}"
                                        class="text-amber-600 hover:text-amber-800 font-medium">
                                        Edit
                                    </a>

                                    <form action="{{ route('tasks.archive', $task) }}"
                                        method="POST"
                                        onsubmit="return confirm('Archive this task?')">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="text-red-600 hover:text-red-800 font-medium">
                                            Archive
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">

                                <div class="text-slate-400 text-4xl mb-3">
                                    ✓
                                </div>

                                <h3 class="font-semibold text-slate-700">
                                    No tasks found
                                </h3>

                                <p class="text-sm text-slate-400 mt-2">
                                    Start by creating your first task.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="p-5 border-t border-slate-100">
            {{ $tasks->links() }}
        </div>

    </div>

    <!-- Archive Link -->
    <div class="mt-6 text-right">
        <a href="{{ route('archive') }}"
            class="text-sm font-semibold text-slate-500 hover:text-primary">
            View Archived Tasks →
        </a>
    </div>

@endsection
