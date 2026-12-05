@extends('layouts.app')

@section('title', 'Users Management — WorkFlow')

@section('content')

{{-- Page header --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-people-fill text-primary me-2"></i>Users Management</h3>
        <p class="text-muted mb-0">Manage all registered users</p>
    </div>
    <a href="{{ route('users.create') }}" class="btn btn-success fw-semibold">
        <i class="bi bi-person-plus me-1"></i>Add User
    </a>
</div>

{{-- Search form --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('users.index') }}" class="d-flex gap-2">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Search by name or email..."
                value="{{ $search }}"
            >
            <button type="submit" class="btn btn-primary px-4 fw-semibold">
                <i class="bi bi-search me-1"></i>Search
            </button>
            @if($search)
            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary px-3">
                <i class="bi bi-x-lg"></i>
            </a>
            @endif
        </form>
    </div>
</div>

{{-- Users table --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-4" style="width: 60px;">#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Phone</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td class="ps-4 text-muted">{{ $user->id }}</td>
                        <td class="fw-semibold">{{ $user->name }}</td>
                        <td class="text-muted">{{ $user->email }}</td>
                        <td>
                            @if($user->role === 'pm')
                                <span class="badge bg-warning text-dark">
                                    <i class="bi bi-briefcase-fill me-1"></i>PM
                                </span>
                            @else
                                <span class="badge bg-info text-dark">
                                    <i class="bi bi-person-badge me-1"></i>Member
                                </span>
                            @endif
                        </td>
                        <td class="text-muted">{{ $user->phone ?? '—' }}</td>
                        <td class="text-end pe-4">
                            <div class="d-flex gap-1 justify-content-end">
                                <a href="{{ route('users.show', $user->id) }}"
                                   class="btn btn-sm btn-primary" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('users.edit', $user->id) }}"
                                   class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('users.destroy', $user->id) }}"
                                      onsubmit="return confirm('Are you sure you want to delete this user?')">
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
                            <i class="bi bi-people fs-1 opacity-25 d-block mb-2"></i>
                            No users found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($users->hasPages())
    <div class="card-footer bg-transparent border-0 d-flex justify-content-center py-3">
        {{ $users->appends(request()->query())->links() }}
    </div>
    @endif
</div>

@endsection
