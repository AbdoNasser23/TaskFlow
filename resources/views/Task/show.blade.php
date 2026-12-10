
@extends('Layout.app')

@section('content')
@php
    $statusStyles = [
        'pending' => 'bg-amber-50 text-amber-700',
        'in_progress' => 'bg-blue-50 text-blue-700',
        'completed' => 'bg-emerald-50 text-emerald-700',
    ];

    $priorityStyles = [
        'low' => 'bg-slate-100 text-slate-600',
        'medium' => 'bg-amber-50 text-amber-700',
        'high' => 'bg-rose-50 text-rose-700',
    ];
@endphp

<div class="max-w-6xl mx-auto text-slate-800">

    <div class="flex items-center justify-between mb-10">
        <div>
            <p class="text-sm text-slate-400 mb-2">WORKSPACE / TASKS / DETAILS</p>
            <h1 class="text-3xl font-bold tracking-tight">Task details</h1>
            <p class="text-slate-500 mt-2">Everything about this task in one place.</p>
        </div>

        <a href="{{ route('index') }}"
           class="text-sm text-slate-500 hover:text-slate-900 transition">
            ← Back to tasks
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

        <main class="lg:col-span-8">

            <div class="flex flex-wrap items-center gap-3 mb-6">
                <span class="text-xs font-semibold px-3 py-1.5 rounded-full {{ $statusStyles[$task->status] ?? 'bg-slate-100 text-slate-600' }}">
                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                </span>

                <span class="text-xs font-semibold px-3 py-1.5 rounded-full {{ $priorityStyles[$task->priority] ?? 'bg-slate-100 text-slate-600' }}">
                    {{ ucfirst($task->priority) }} priority
                </span>
            </div>

            <h2 class="text-3xl md:text-4xl font-bold tracking-tight leading-tight break-words">
                {{ $task->title }}
            </h2>

            <div class="flex flex-wrap gap-x-6 gap-y-2 text-sm text-slate-400 mt-5 pb-8 border-b border-slate-200">
                <span>Created {{ $task->created_at->format('d M Y') }}</span>
                <span>Updated {{ $task->updated_at->diffForHumans() }}</span>
            </div>

            <section class="py-8">
                <h3 class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-5">
                    Description
                </h3>

                <p class="text-slate-600 leading-8 whitespace-pre-line break-words">
                    {{ $task->description ?: 'No description has been added.' }}
                </p>
            </section>

            <section class="border-t border-slate-200 pt-8">
                <h3 class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-5">
                    Schedule
                </h3>

                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 text-xl">
                        ◷
                    </div>

                    <div>
                        <p class="text-sm text-slate-400">Due date</p>
                        <p class="font-semibold text-slate-800 mt-1">
                            {{ $task->due_date?->format('l, d F Y - h:i A') ?? 'No due date set' }}
                        </p>
                    </div>
                </div>
            </section>

        </main>

        <aside class="lg:col-span-4">
            <div class="bg-white border border-slate-200 rounded-2xl p-6">

                <h3 class="font-bold text-slate-800 mb-6">Actions</h3>

                <a href="{{ route('tasks.edit', $task->id) }}"
                   class="flex items-center justify-between w-full bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl px-5 py-3.5 text-sm font-semibold transition">
                    Edit task
                    <span>→</span>
                </a>

                <div class="border-t border-slate-100 my-6"></div>

                <p class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-4">
                    Task information
                </p>

                <div class="space-y-5 text-sm">
                    
                    <div class="flex justify-between gap-3">
                        <span class="text-slate-400">Status</span>
                        <span class="font-semibold text-slate-700">
                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-3">
                        <span class="text-slate-400">Priority</span>
                        <span class="font-semibold text-slate-700">
                            {{ ucfirst($task->priority) }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-3">
                        <span class="text-slate-400">Due date</span>
                        <span class="font-semibold text-slate-700 text-right">
                            {{ $task->due_date?->format('d M Y') ?? 'Not set' }}
                        </span>
                    </div>
                </div>

                <div class="border-t border-slate-100 my-6"></div>

                <form action="{{ route('tasks.archive', $task->id) }}"
                      method="POST"
                      onsubmit="return confirm('Are you sure you want to archive this task?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="w-full text-sm font-semibold text-red-600 hover:bg-red-50 rounded-xl py-3 transition">
                        Archive task
                    </button>
                </form>

                <a href="{{ route('archive') }}"
                   class="block text-center text-xs text-slate-400 hover:text-slate-700 mt-3 transition">
                    View archived tasks
                </a>

            </div>
        </aside>

    </div>
</div>
@endsection
