
@extends('Layout.app')

@section('content')
<div class="max-w-6xl mx-auto text-slate-800">

    <div class="flex items-center justify-between mb-10">
        <div>
            <p class="text-sm text-slate-400 mb-2">WORKSPACE / TASKS / EDIT</p>
            <h1 class="text-3xl font-bold tracking-tight">Edit task</h1>
            <p class="text-slate-500 mt-2">Update your task information.</p>
        </div>

        <a href="{{ route('index') }}"
           class="text-sm text-slate-500 hover:text-slate-900 transition">
            ← Back to tasks
        </a>
    </div>

    <form action="{{ route('tasks.update', $task->id) }}" method="POST"
          class="grid grid-cols-1 lg:grid-cols-12 gap-12">
        @csrf
        @method('PUT')

        <div class="lg:col-span-8 space-y-8">

            <div>
                <label for="title" class="block text-sm font-semibold mb-3">
                    Task title
                </label>

                <input id="title" name="title" type="text"
                       value="{{ old('title', $task->title) }}"
                       class="w-full border-0 border-b-2 border-slate-200 bg-transparent px-0 py-4 text-2xl font-medium focus:border-indigo-600 focus:ring-0 outline-none transition">

                @error('title')
                    <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold mb-3">
                    Description
                </label>

                <textarea id="description" name="description" rows="9"
                          class="w-full rounded-2xl border border-slate-200 bg-white p-5 text-sm leading-7 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100 outline-none transition resize-y">{{ old('description', $task->description) }}</textarea>

                @error('description')
                    <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <aside class="lg:col-span-4">
            <div class="border-t lg:border-t-0 lg:border-l border-slate-200 lg:pl-8 pt-6 lg:pt-0 space-y-7">

                <div>
                    <p class="text-xs uppercase tracking-widest text-slate-400 mb-4">
                        Task properties
                    </p>

                    <label for="status" class="block text-sm font-semibold mb-2">
                        Status
                    </label>

                    <select id="status" name="status"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100 outline-none">
                        <option value="pending" @selected(old('status', $task->status) == 'pending')>Pending</option>
                        <option value="in_progress" @selected(old('status', $task->status) == 'in_progress')>In Progress</option>
                        <option value="completed" @selected(old('status', $task->status) == 'completed')>Completed</option>
                    </select>

                    @error('status')
                        <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="priority" class="block text-sm font-semibold mb-2">
                        Priority
                    </label>

                    <select id="priority" name="priority"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100 outline-none">
                        <option value="low" @selected(old('priority', $task->priority) == 'low')>Low</option>
                        <option value="medium" @selected(old('priority', $task->priority) == 'medium')>Medium</option>
                        <option value="high" @selected(old('priority', $task->priority) == 'high')>High</option>
                    </select>

                    @error('priority')
                        <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="due_date" class="block text-sm font-semibold mb-2">
                        Due date
                    </label>

                    <input id="due_date" name="due_date" type="datetime-local"
                           value="{{ old('due_date', $task->due_date?->format('Y-m-d\TH:i')) }}"
                           class="w-full min-w-0 rounded-xl border border-slate-200 bg-white px-3 py-3 text-sm focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100 outline-none">

                    @error('due_date')
                        <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-5 border-t border-slate-200 space-y-3">
                    <button type="submit"
                            class="w-full rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white py-3.5 text-sm font-semibold transition">
                        Save changes <span class="ml-2">→</span>
                    </button>

                    <a href="{{ route('tasks.show', $task->id) }}"
                       class="block text-center text-sm text-slate-500 hover:text-slate-900 py-2 transition">
                        Cancel
                    </a>
                </div>

                <div class="pt-5 border-t border-slate-200">
                    <p class="text-xs text-slate-400">Created on</p>
                    <p class="text-sm font-medium text-slate-700 mt-1">
                        {{ $task->created_at->format('d M Y, h:i A') }}
                    </p>
                </div>

            </div>
        </aside>
    </form>
</div>
@endsection
