<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $user   = auth()->user();

        $tasks = Task::with(['project', 'assignedUser'])
            ->when($user->role === 'member', fn($q) => $q->where('assigned_to', $user->id))
            ->when($search, fn($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('tasks.index', compact('tasks', 'search'));
    }

    public function create()
    {
        $projects = Project::orderBy('name')->get();
        $members  = User::where('role', 'member')->orderBy('name')->get();

        return view('tasks.create', compact('projects', 'members'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status'      => ['required', 'in:todo,in_progress,done'],
            'project_id'  => ['required', 'exists:projects,id'],
            'assigned_to' => ['nullable', 'exists:users,id'],
        ]);

        Task::create($request->only(['title', 'description', 'status', 'project_id', 'assigned_to']));

        return redirect()->route('tasks.index')->with('success', 'Task created successfully');
    }

    public function show($id)
    {
        $task = Task::with(['project', 'assignedUser'])->findOrFail($id);

        return view('tasks.show', compact('task'));
    }

    public function edit($id)
    {
        $user = auth()->user();

        if ($user->role === 'member') {
            $task = Task::where('id', $id)->where('assigned_to', $user->id)->firstOrFail();
        } else {
            $task = Task::findOrFail($id);
        }

        $projects = Project::orderBy('name')->get();
        $members  = User::where('role', 'member')->orderBy('name')->get();

        return view('tasks.edit', compact('task', 'projects', 'members'));
    }

    public function update(Request $request, $id)
    {
        $user = auth()->user();

        if ($user->role === 'member') {
            $task = Task::where('id', $id)->where('assigned_to', $user->id)->firstOrFail();

            $request->validate([
                'status' => ['required', 'in:todo,in_progress,done'],
            ]);

            $task->update($request->only('status'));
        } else {
            $task = Task::findOrFail($id);

            $request->validate([
                'title'       => ['required', 'string', 'max:255'],
                'description' => ['nullable', 'string'],
                'status'      => ['required', 'in:todo,in_progress,done'],
                'project_id'  => ['required', 'exists:projects,id'],
                'assigned_to' => ['nullable', 'exists:users,id'],
            ]);

            $task->update($request->only(['title', 'description', 'status', 'project_id', 'assigned_to']));
        }

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully');
    }

    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully');
    }
}
