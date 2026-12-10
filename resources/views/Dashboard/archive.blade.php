
@extends('Layout.app')

@section('title', 'Archived Tasks')

@section('content')

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center
        justify-between gap-4 mb-8">

        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">
                Archived Tasks
            </h1>

            <p class="text-slate-500 mt-2 text-sm">
                Manage your archived tasks.
            </p>
        </div>

        <a href="{{ route('index') }}"
            class="inline-flex items-center justify-center
            border border-slate-300 hover:bg-slate-100
            px-5 py-3 rounded-lg text-sm font-semibold transition">
            Back to Tasks
        </a>

    </div>

    <!-- Archived Tasks Table -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">

        <div class="p-5 border-b border-slate-200">
            <h2 class="font-bold text-lg">Archive List</h2>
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
                                <span class="px-3 py-1 rounded-full text-xs
                                    font-semibold bg-slate-100 text-slate-600">
                                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-slate-500 whitespace-nowrap">
                                {{ $task->due_date?->format('M d, Y') ?? 'No date' }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-3">

                                    <!-- Restore -->
                                    <form action="{{ route('tasks.restore', $task->id) }}"
                                        method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="text-green-600 hover:text-green-800 font-medium">
                                            Restore
                                        </button>
                                    </form>

                                    <!-- Force Delete -->
                                    <form action="{{ route('tasks.force-delete', $task->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Permanently delete this task?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="text-red-600 hover:text-red-800 font-medium">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">

                                <div class="text-slate-400 text-4xl mb-3">
                                    📂
                                </div>

                                <h3 class="font-semibold text-slate-700">
                                    Archive is empty
                                </h3>

                                <p class="text-sm text-slate-400 mt-2">
                                    You don't have any archived tasks.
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

@endsection
