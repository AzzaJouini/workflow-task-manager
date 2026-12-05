@extends('layouts.app')

@section('title', 'Project Details — WorkFlow')

@section('content')

{{-- Page header --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-folder2-open text-primary me-2"></i>Project Details</h3>
        <p class="text-muted mb-0">Viewing project: <strong>{{ $project->name }}</strong></p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
        <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-warning fw-semibold">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
    </div>
</div>

{{-- Project details card --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header border-0 py-3 px-4"
         style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-white bg-opacity-25 rounded-3 p-2">
                <i class="bi bi-folder2-open text-white fs-4"></i>
            </div>
            <div>
                <h5 class="text-white fw-bold mb-0">{{ $project->name }}</h5>
                <span class="text-white opacity-75 small">Project #{{ $project->id }}</span>
            </div>
        </div>
    </div>
    <div class="card-body p-4">
        <dl class="row mb-0">

            <dt class="col-sm-3 text-muted fw-normal"><i class="bi bi-card-text me-1"></i>Description</dt>
            <dd class="col-sm-9">
                {{ $project->description ?? '—' }}
            </dd>

            <dt class="col-sm-3 text-muted fw-normal"><i class="bi bi-activity me-1"></i>Status</dt>
            <dd class="col-sm-9">
                @if($project->status === 'active')
                    <span class="badge bg-success"><i class="bi bi-play-circle me-1"></i>Active</span>
                @elseif($project->status === 'completed')
                    <span class="badge bg-primary"><i class="bi bi-check-circle me-1"></i>Completed</span>
                @else
                    <span class="badge bg-warning text-dark"><i class="bi bi-pause-circle me-1"></i>On Hold</span>
                @endif
            </dd>

            <dt class="col-sm-3 text-muted fw-normal"><i class="bi bi-person me-1"></i>Created By</dt>
            <dd class="col-sm-9">{{ $project->user->name ?? '—' }}</dd>

            <dt class="col-sm-3 text-muted fw-normal"><i class="bi bi-calendar me-1"></i>Created At</dt>
            <dd class="col-sm-9">{{ $project->created_at->format('d M Y, H:i') }}</dd>

        </dl>
    </div>
</div>

{{-- Tasks section --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-transparent border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
        <h6 class="fw-bold mb-0"><i class="bi bi-check2-square text-primary me-2"></i>Tasks</h6>
        <span class="badge bg-secondary rounded-pill">{{ $project->tasks->count() }}</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Assigned To</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($project->tasks as $task)
                    <tr>
                        <td class="ps-4 text-muted">{{ $task->id }}</td>
                        <td class="fw-semibold">{{ $task->title }}</td>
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
                        <td class="text-muted">{{ $task->assignedUser->name ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            <i class="bi bi-check2-square fs-2 opacity-25 d-block mb-2"></i>
                            No tasks yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
