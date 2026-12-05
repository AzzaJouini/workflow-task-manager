@extends('layouts.app')

@section('title', 'Projects Management — WorkFlow')

@section('content')

{{-- Page header --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-folder2-open text-primary me-2"></i>Projects Management</h3>
        <p class="text-muted mb-0">Manage all WorkFlow projects</p>
    </div>
    <a href="{{ route('projects.create') }}" class="btn btn-success fw-semibold">
        <i class="bi bi-folder-plus me-1"></i>Add Project
    </a>
</div>

{{-- Search form --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('projects.index') }}" class="d-flex gap-2">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Search by project name..."
                value="{{ $search }}"
            >
            <button type="submit" class="btn btn-primary px-4 fw-semibold">
                <i class="bi bi-search me-1"></i>Search
            </button>
            @if($search)
            <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary px-3">
                <i class="bi bi-x-lg"></i>
            </a>
            @endif
        </form>
    </div>
</div>

{{-- Projects table --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-4" style="width: 60px;">#</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Created By</th>
                        <th class="text-center">Tasks</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                    <tr>
                        <td class="ps-4 text-muted">{{ $project->id }}</td>
                        <td class="fw-semibold">{{ $project->name }}</td>
                        <td>
                            @if($project->status === 'active')
                                <span class="badge bg-success">
                                    <i class="bi bi-play-circle me-1"></i>Active
                                </span>
                            @elseif($project->status === 'completed')
                                <span class="badge bg-primary">
                                    <i class="bi bi-check-circle me-1"></i>Completed
                                </span>
                            @else
                                <span class="badge bg-warning text-dark">
                                    <i class="bi bi-pause-circle me-1"></i>On Hold
                                </span>
                            @endif
                        </td>
                        <td class="text-muted">{{ $project->user->name ?? '—' }}</td>
                        <td class="text-center">
                            <span class="badge bg-secondary rounded-pill">{{ $project->tasks_count ?? $project->tasks->count() }}</span>
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex gap-1 justify-content-end">
                                <a href="{{ route('projects.show', $project->id) }}"
                                   class="btn btn-sm btn-primary" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('projects.edit', $project->id) }}"
                                   class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('projects.destroy', $project->id) }}"
                                      onsubmit="return confirm('Are you sure you want to delete this project?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="bi bi-folder2 fs-1 opacity-25 d-block mb-2"></i>
                            No projects found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($projects->hasPages())
    <div class="card-footer bg-transparent border-0 d-flex justify-content-center py-3">
        {{ $projects->appends(request()->query())->links() }}
    </div>
    @endif
</div>

@endsection
