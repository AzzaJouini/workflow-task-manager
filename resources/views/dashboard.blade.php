@extends('layouts.app')

@section('title', 'Dashboard — WorkFlow')

@section('content')

{{-- Welcome banner --}}
<div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);">
    <div class="card-body p-4 text-white">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center"
                 style="width: 56px; height: 56px; flex-shrink: 0;">
                <i class="bi bi-person-fill fs-3"></i>
            </div>
            <div>
                <h4 class="fw-bold mb-1">Welcome, {{ Auth::user()->name }}!</h4>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    @if(Auth::user()->role === 'pm')
                        <span class="badge bg-warning text-dark">
                            <i class="bi bi-briefcase-fill me-1"></i>Project Manager
                        </span>
                    @else
                        <span class="badge bg-light text-dark">
                            <i class="bi bi-person-badge me-1"></i>Team Member
                        </span>
                    @endif
                    <span class="small opacity-75">{{ Auth::user()->email }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

@if(Auth::user()->role === 'pm')
{{-- ===================== PM VIEW ===================== --}}

{{-- Stat cards row --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                    <i class="bi bi-people-fill fs-4 text-primary"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Users</div>
                    <div class="fw-bold fs-4">{{ $totalUsers }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-success bg-opacity-10 rounded-3 p-3">
                    <i class="bi bi-folder-fill fs-4 text-success"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Projects</div>
                    <div class="fw-bold fs-4">{{ $totalProjects }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3" style="background: rgba(111,66,193,0.1);">
                    <i class="bi bi-check2-square fs-4" style="color: #6f42c1;"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Tasks</div>
                    <div class="fw-bold fs-4">{{ $totalTasks }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3" style="background: rgba(13,202,240,0.1);">
                    <i class="bi bi-check-circle-fill fs-4 text-info"></i>
                </div>
                <div>
                    <div class="text-muted small">Completed Tasks</div>
                    <div class="fw-bold fs-4">{{ $doneCount }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Task status breakdown --}}
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body py-3 px-4">
                <div class="d-flex align-items-center gap-4 flex-wrap">
                    <span class="small fw-semibold text-muted">Task breakdown:</span>
                    <span class="badge bg-secondary fs-6 px-3 py-2">
                        <i class="bi bi-circle me-1"></i>To Do: {{ $todoCount }}
                    </span>
                    <span class="badge bg-warning text-dark fs-6 px-3 py-2">
                        <i class="bi bi-arrow-clockwise me-1"></i>In Progress: {{ $inProgressCount }}
                    </span>
                    <span class="badge bg-success fs-6 px-3 py-2">
                        <i class="bi bi-check-circle me-1"></i>Done: {{ $doneCount }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Recent projects & recent tasks --}}
<div class="row g-4">

    {{-- Recent Projects --}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
                <h6 class="fw-bold mb-0"><i class="bi bi-folder2-open text-primary me-2"></i>Recent Projects</h6>
                <a href="{{ route('projects.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Name</th>
                                <th>Status</th>
                                <th>Created By</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentProjects as $project)
                            <tr>
                                <td class="ps-4 fw-semibold">
                                    <a href="{{ route('projects.show', $project->id) }}" class="text-decoration-none">
                                        {{ $project->name }}
                                    </a>
                                </td>
                                <td>
                                    @if($project->status === 'active')
                                        <span class="badge bg-success">Active</span>
                                    @elseif($project->status === 'completed')
                                        <span class="badge bg-primary">Completed</span>
                                    @else
                                        <span class="badge bg-warning text-dark">On Hold</span>
                                    @endif
                                </td>
                                <td class="text-muted">{{ $project->user->name ?? '—' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">No projects yet.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Tasks --}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
                <h6 class="fw-bold mb-0"><i class="bi bi-check2-square text-primary me-2"></i>Recent Tasks</h6>
                <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Title</th>
                                <th>Status</th>
                                <th>Assigned To</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTasks as $task)
                            <tr>
                                <td class="ps-4 fw-semibold">
                                    <a href="{{ route('tasks.show', $task->id) }}" class="text-decoration-none">
                                        {{ $task->title }}
                                    </a>
                                </td>
                                <td>
                                    @if($task->status === 'todo')
                                        <span class="badge bg-secondary">To Do</span>
                                    @elseif($task->status === 'in_progress')
                                        <span class="badge bg-warning text-dark">In Progress</span>
                                    @else
                                        <span class="badge bg-success">Done</span>
                                    @endif
                                </td>
                                <td class="text-muted">{{ $task->assignedUser->name ?? 'Unassigned' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">No tasks yet.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

@else
{{-- ===================== MEMBER VIEW ===================== --}}

{{-- Stat cards --}}
<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                    <i class="bi bi-list-task fs-4 text-primary"></i>
                </div>
                <div>
                    <div class="text-muted small">My Tasks</div>
                    <div class="fw-bold fs-4">{{ $totalMyTasks }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                    <i class="bi bi-arrow-clockwise fs-4 text-warning"></i>
                </div>
                <div>
                    <div class="text-muted small">In Progress</div>
                    <div class="fw-bold fs-4">{{ $inProgressCount }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-success bg-opacity-10 rounded-3 p-3">
                    <i class="bi bi-check-circle-fill fs-4 text-success"></i>
                </div>
                <div>
                    <div class="text-muted small">Completed</div>
                    <div class="fw-bold fs-4">{{ $doneCount }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Recent tasks table --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-transparent border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
        <h6 class="fw-bold mb-0"><i class="bi bi-check2-square text-primary me-2"></i>My Recent Tasks</h6>
        <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Title</th>
                        <th>Project</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentTasks as $task)
                    <tr>
                        <td class="ps-4 fw-semibold">{{ $task->title }}</td>
                        <td class="text-muted">{{ $task->project->name ?? '—' }}</td>
                        <td>
                            @if($task->status === 'todo')
                                <span class="badge bg-secondary">To Do</span>
                            @elseif($task->status === 'in_progress')
                                <span class="badge bg-warning text-dark">In Progress</span>
                            @else
                                <span class="badge bg-success">Done</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-arrow-repeat me-1"></i>Update Status
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-1 opacity-25 d-block mb-2"></i>
                            No tasks assigned to you yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endif

@endsection
