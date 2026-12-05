@extends('layouts.app')

@section('title', auth()->user()->role === 'pm' ? 'Edit Task — WorkFlow' : 'Update Task Status — WorkFlow')

@section('content')

{{-- Page header --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        @if(auth()->user()->role === 'pm')
            <h3 class="fw-bold mb-1"><i class="bi bi-pencil-square text-warning me-2"></i>Edit Task</h3>
            <p class="text-muted mb-0">Update details for <strong>{{ $task->title }}</strong></p>
        @else
            <h3 class="fw-bold mb-1"><i class="bi bi-arrow-repeat text-warning me-2"></i>Update Task Status</h3>
            <p class="text-muted mb-0">Task: <strong>{{ $task->title }}</strong></p>
        @endif
    </div>
    <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-md-5">

                <form method="POST" action="{{ route('tasks.update', $task->id) }}">
                    @csrf

                    @if(auth()->user()->role === 'pm')
                    {{-- PM sees all fields --}}

                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">Task Title</label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title', $task->title) }}"
                            class="form-control @error('title') is-invalid @enderror"
                            required
                            autofocus
                        >
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">
                            Description <span class="text-muted fw-normal">(optional)</span>
                        </label>
                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            class="form-control @error('description') is-invalid @enderror"
                        >{{ old('description', $task->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="project_id" class="form-label fw-semibold">Project</label>
                        <select
                            id="project_id"
                            name="project_id"
                            class="form-select @error('project_id') is-invalid @enderror"
                            required
                        >
                            @foreach($projects as $project)
                            <option value="{{ $project->id }}"
                                {{ old('project_id', $task->project_id) == $project->id ? 'selected' : '' }}>
                                {{ $project->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('project_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="assigned_to" class="form-label fw-semibold">Assigned To</label>
                        <select
                            id="assigned_to"
                            name="assigned_to"
                            class="form-select @error('assigned_to') is-invalid @enderror"
                        >
                            <option value="">Unassigned</option>
                            @foreach($members as $member)
                            <option value="{{ $member->id }}"
                                {{ old('assigned_to', $task->assigned_to) == $member->id ? 'selected' : '' }}>
                                {{ $member->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('assigned_to')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="status" class="form-label fw-semibold">Status</label>
                        <select
                            id="status"
                            name="status"
                            class="form-select @error('status') is-invalid @enderror"
                            required
                        >
                            <option value="todo"        {{ old('status', $task->status) === 'todo'        ? 'selected' : '' }}>To Do</option>
                            <option value="in_progress" {{ old('status', $task->status) === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="done"        {{ old('status', $task->status) === 'done'        ? 'selected' : '' }}>Done</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @else
                    {{-- Member sees status only --}}

                    <div class="alert alert-info d-flex align-items-center gap-2 mb-4">
                        <i class="bi bi-info-circle-fill flex-shrink-0"></i>
                        You can only update the task status.
                    </div>

                    <div class="mb-4">
                        <label for="status" class="form-label fw-semibold">Status</label>
                        <select
                            id="status"
                            name="status"
                            class="form-select @error('status') is-invalid @enderror"
                            required
                            autofocus
                        >
                            <option value="todo"        {{ old('status', $task->status) === 'todo'        ? 'selected' : '' }}>To Do</option>
                            <option value="in_progress" {{ old('status', $task->status) === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="done"        {{ old('status', $task->status) === 'done'        ? 'selected' : '' }}>Done</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @endif

                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary px-4">
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-warning px-4 fw-semibold">
                            <i class="bi bi-check-lg me-1"></i>Update Task
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

@endsection
