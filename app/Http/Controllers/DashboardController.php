<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class DashboardController extends Controller
{
    public function index()
    {

        Gate::authorize('viewAny', Task::class);
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $tasks = $user->tasks()->latest()->paginate(10);
        return view('Dashboard.index',compact('tasks'));
    }
    public function archive()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $tasks = $user->tasks()->onlyTrashed()->orderByDesc('deleted_at')->paginate(10);
        return view('Dashboard.archive',compact('tasks'));
    }
}
