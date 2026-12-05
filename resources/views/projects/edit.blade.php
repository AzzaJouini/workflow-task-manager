@extends('layouts.app')

@section('title', 'Edit Project — WorkFlow')

@section('content')

{{-- Page header --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-pencil-square text-warning me-2"></i>Edit Project</h3>
        <p class="text-muted mb-0">Update details for <strong>{{ $project->name }}</strong></p>
    </div>
    <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-md-5">

                <form method="POST" action="{{ route('projects.update', $project->id) }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Project Name</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $project->name) }}"
                            class="form-control @error('name') is-invalid @enderror"
                            required
                            autofocus
                        >
                        @error('name')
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
                        >{{ old('description', $project->description) }}</textarea>
                        @error('description')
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
                            <option value="active"    {{ old('status', $project->status) === 'active'    ? 'selected' : '' }}>Active</option>
                            <option value="completed" {{ old('status', $project->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="on_hold"   {{ old('status', $project->status) === 'on_hold'   ? 'selected' : '' }}>On Hold</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary px-4">
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-warning px-4 fw-semibold">
                            <i class="bi bi-check-lg me-1"></i>Update Project
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

@endsection
