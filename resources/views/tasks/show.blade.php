@extends('layouts.app')

@section('title', 'Task Details — WorkFlow')

@section('content')

{{-- Page header --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-check2-square text-primary me-2"></i>Task Details</h3>
        <p class="text-muted mb-0">Viewing task: <strong>{{ $task->title }}</strong></p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
        <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-warning fw-semibold">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">

            {{-- Card header banner --}}
            <div class="card-header border-0 py-3 px-4"
                 style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-white bg-opacity-25 rounded-3 p-2">
                        <i class="bi bi-check2-square text-white fs-4"></i>
                    </div>
                    <div>
                        <h5 class="text-white fw-bold mb-0">{{ $task->title }}</h5>
                        <span class="text-white opacity-75 small">Task #{{ $task->id }}</span>
                    </div>
                </div>
            </div>

            {{-- Details --}}
            <div class="card-body p-4">
                <dl class="row mb-0">

                    <dt class="col-sm-4 text-muted fw-normal"><i class="bi bi-card-text me-1"></i>Description</dt>
                    <dd class="col-sm-8">{{ $task->description ?? '—' }}</dd>

                    <dt class="col-sm-4 text-muted fw-normal"><i class="bi bi-activity me-1"></i>Status</dt>
                    <dd class="col-sm-8">
                        @if($task->status === 'todo')
                            <span class="badge bg-secondary"><i class="bi bi-circle me-1"></i>To Do</span>
                        @elseif($task->status === 'in_progress')
                            <span class="badge bg-warning text-dark"><i class="bi bi-arrow-clockwise me-1"></i>In Progress</span>
                        @else
                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Done</span>
                        @endif
                    </dd>

                    <dt class="col-sm-4 text-muted fw-normal"><i class="bi bi-folder me-1"></i>Project</dt>
                    <dd class="col-sm-8">
                        @if($task->project)
                            @if(auth()->user()->role === 'pm')
                                <a href="{{ route('projects.show', $task->project->id) }}"
                                   class="text-decoration-none">
                                    {{ $task->project->name }}
                                </a>
                            @else
                                {{ $task->project->name }}
                            @endif
                        @else
                            —
                        @endif
                    </dd>

                    <dt class="col-sm-4 text-muted fw-normal"><i class="bi bi-person me-1"></i>Assigned To</dt>
                    <dd class="col-sm-8">{{ $task->assignedUser->name ?? 'Unassigned' }}</dd>

                    <dt class="col-sm-4 text-muted fw-normal"><i class="bi bi-calendar me-1"></i>Created At</dt>
                    <dd class="col-sm-8">{{ $task->created_at->format('d M Y, H:i') }}</dd>

                </dl>
            </div>

        </div>
    </div>
</div>

@endsection
