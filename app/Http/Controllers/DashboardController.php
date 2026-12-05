<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'pm') {
            $totalUsers    = User::count();
            $totalProjects = Project::count();
            $totalTasks    = Task::count();

            $todoCount       = Task::where('status', 'todo')->count();
            $inProgressCount = Task::where('status', 'in_progress')->count();
            $doneCount       = Task::where('status', 'done')->count();

            $recentProjects = Project::with('user')->latest()->take(5)->get();
            $recentTasks    = Task::with(['project', 'assignedUser'])->latest()->take(5)->get();

            return view('dashboard', compact(
                'totalUsers', 'totalProjects', 'totalTasks',
                'todoCount', 'inProgressCount', 'doneCount',
                'recentProjects', 'recentTasks'
            ));
        }

        // Member
        $todoCount       = Task::where('assigned_to', $user->id)->where('status', 'todo')->count();
        $inProgressCount = Task::where('assigned_to', $user->id)->where('status', 'in_progress')->count();
        $doneCount       = Task::where('assigned_to', $user->id)->where('status', 'done')->count();
        $totalMyTasks    = $todoCount + $inProgressCount + $doneCount;

        $recentTasks = Task::with('project')
            ->where('assigned_to', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalMyTasks', 'todoCount', 'inProgressCount', 'doneCount',
            'recentTasks'
        ));
    }
}
