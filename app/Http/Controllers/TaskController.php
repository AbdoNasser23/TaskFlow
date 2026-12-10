<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', Task::class);
        return view('Task.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateTaskRequest $request)
    {

        Gate::authorize('create', Task::class);

        $validated = $request->validated();
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->tasks()->create($validated);

        return to_route('index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        Gate::authorize('view', $task);
        return view('Task.show',compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        Gate::authorize('update', $task);
        return view('Task.edit',compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        Gate::authorize('update', $task);
        $validated = $request->validated();
        $task->update($validated);

        return to_route('index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        Gate::authorize('delete', $task);
        $task->delete();

        return to_route('archive');
    }

    public function forceDelete(int $task)
    {
        Gate::authorize('forceDelete', Task::class);
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $task = $user->tasks()->onlyTrashed()->findOrFail($task);

        $task->forceDelete();

        return to_route('index');
    }

    public function restore(int $task)
    {
        Gate::authorize('restore', Task::class);
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $task = $user->tasks()->onlyTrashed()->findOrFail($task);

        $task->restore();

        return to_route('index');
    }
}
