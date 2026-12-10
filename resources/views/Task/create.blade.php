
@extends('Layout.app')

@section('content')
<div class="max-w-6xl mx-auto text-slate-800">

    <div class="flex items-center justify-between mb-10">
        <div>
            <p class="text-sm text-slate-400 mb-2">WORKSPACE / TASKS</p>
            <h1 class="text-3xl font-bold tracking-tight">Create task</h1>
            <p class="text-slate-500 mt-2">Add something new to your schedule.</p>
        </div>

        <a href="{{ route('index') }}"
           class="text-sm text-slate-500 hover:text-slate-900 transition">
            ← Back to tasks
        </a>
    </div>

    <form action="{{ route('tasks.store') }}" method="POST"
          class="grid grid-cols-1 lg:grid-cols-12 gap-12">
        @csrf

        <div class="lg:col-span-8 space-y-8">

            <div>
                <label for="title" class="block text-sm font-semibold mb-3">
                    Task title
                </label>

                <input id="title" name="title" type="text"
                       value="{{ old('title') }}"
                       placeholder="e.g. Finish Laravel project"
                       class="w-full border-0 border-b-2 border-slate-200 bg-transparent px-0 py-4 text-2xl font-medium placeholder:text-slate-300 focus:border-indigo-600 focus:ring-0 outline-none transition">

                @error('title')
                    <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold mb-3">
                    Description
                </label>

                <textarea id="description" name="description" rows="9"
                          placeholder="Write down the details of your task..."
                          class="w-full rounded-2xl border border-slate-200 bg-white p-5 text-sm leading-7 placeholder:text-slate-300 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100 outline-none transition resize-y">{{ old('description') }}</textarea>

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

                    <label for="priority" class="block text-sm font-semibold mb-2">
                        Priority
                    </label>

                    <select id="priority" name="priority"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100 outline-none">
                        <option value="low" @selected(old('priority', 'medium') == 'low')>Low</option>
                        <option value="medium" @selected(old('priority', 'medium') == 'medium')>Medium</option>
                        <option value="high" @selected(old('priority') == 'high')>High</option>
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
                           value="{{ old('due_date') }}"
                           class="w-full min-w-0 rounded-xl border border-slate-200 bg-white px-3 py-3 text-sm focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100 outline-none">

                    @error('due_date')
                        <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-5 border-t border-slate-200 space-y-3">
                    <button type="submit"
                            class="w-full rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white py-3.5 text-sm font-semibold transition">
                        Create task <span class="ml-2">→</span>
                    </button>

                    <a href="{{ route('index') }}"
                       class="block text-center text-sm text-slate-500 hover:text-slate-900 py-2 transition">
                        Cancel
                    </a>
                </div>

                <p class="text-xs text-slate-400 leading-6">
                    Keep your tasks clear and focused. You can always update their details later.
                </p>
            </div>
        </aside>
    </form>
</div>
@endsection
