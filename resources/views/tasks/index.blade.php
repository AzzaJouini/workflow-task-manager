@extends('layouts.app')

@section('title', auth()->user()->role === 'pm' ? 'Tasks Management — WorkFlow' : 'My Tasks — WorkFlow')

@section('content')

{{-- Page header --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        @if(auth()->user()->role === 'pm')
            <h3 class="fw-bold mb-1"><i class="bi bi-check2-square text-primary me-2"></i>Tasks Management</h3>
            <p class="text-muted mb-0">Manage all tasks across projects</p>
        @else
            <h3 class="fw-bold mb-1"><i class="bi bi-check2-square text-primary me-2"></i>My Tasks</h3>
            <p class="text-muted mb-0">Tasks assigned to you</p>
        @endif
    </div>
    @if(auth()->user()->role === 'pm')
    <a href="{{ route('tasks.create') }}" class="btn btn-success fw-semibold">
        <i class="bi bi-plus-circle me-1"></i>Add Task
    </a>
    @endif
</div>

{{-- Search form --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('tasks.index') }}" class="d-flex gap-2">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Search by task title..."
                value="{{ $search }}"
            >
            <button type="submit" class="btn btn-primary px-4 fw-semibold">
                <i class="bi bi-search me-1"></i>Search
            </button>
            @if($search)
            <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary px-3">
                <i class="bi bi-x-lg"></i>
            </a>
            @endif
        </form>
    </div>
</div>

{{-- Tasks table --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-4" style="width: 60px;">#</th>
                        <th>Title</th>
                        <th>Project</th>
                        <th>Status</th>
                        <th>Assigned To</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $task)
                    <tr>
                        <td class="ps-4 text-muted">{{ $task->id }}</td>
                        <td class="fw-semibold">{{ $task->title }}</td>
                        <td class="text-muted">{{ $task->project->name ?? '—' }}</td>
                        <td>
                            @if($task->status === 'todo')
                                <span class="badge bg-secondary">
                                    <i class="bi bi-circle me-1"></i>To Do
                                </span>
                            @elseif($task->status === 'in_progress')
                                <span class="badge bg-warning text-dark">
                                    <i class="bi bi-arrow-clockwise me-1"></i>In Progress
                                </span>
                            @else
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle me-1"></i>Done
                                </span>
                            @endif
                        </td>
                        <td class="text-muted">{{ $task->assignedUser->name ?? 'Unassigned' }}</td>
                        <td class="text-end pe-4">
                            <div class="d-flex gap-1 justify-content-end">
                                <a href="{{ route('tasks.show', $task->id) }}"
                                   class="btn btn-sm btn-primary" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('tasks.edit', $task->id) }}"
                                   class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if(auth()->user()->role === 'pm')
                                <form method="POST" action="{{ route('tasks.destroy', $task->id) }}"
                                      onsubmit="return confirm('Are you sure you want to delete this task?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="bi bi-check2-square fs-1 opacity-25 d-block mb-2"></i>
                            No tasks found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($tasks->hasPages())
    <div class="card-footer bg-transparent border-0 d-flex justify-content-center py-3">
        {{ $tasks->appends(request()->query())->links() }}
    </div>
    @endif
</div>

@endsection
