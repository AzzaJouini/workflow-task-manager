@extends('layouts.app')

@section('title', 'My Profile — WorkFlow')

@section('content')

{{-- Page header --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-person-circle text-primary me-2"></i>My Profile</h3>
        <p class="text-muted mb-0">View and manage your account details</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('profile.edit') }}" class="btn btn-primary fw-semibold">
            <i class="bi bi-pencil me-1"></i>Edit Profile
        </a>
        <a href="{{ route('profile.password') }}" class="btn btn-outline-secondary fw-semibold">
            <i class="bi bi-lock me-1"></i>Change Password
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">

            {{-- Blue gradient banner --}}
            <div class="card-header border-0 py-4 px-4 text-center"
                 style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);">
                <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                     style="width: 72px; height: 72px;">
                    <i class="bi bi-person-fill text-primary" style="font-size: 2rem;"></i>
                </div>
                <h5 class="text-white fw-bold mb-1">{{ $user->name }}</h5>
                <div class="d-flex align-items-center justify-content-center gap-2 flex-wrap">
                    @if($user->role === 'pm')
                        <span class="badge bg-warning text-dark">
                            <i class="bi bi-briefcase-fill me-1"></i>Project Manager
                        </span>
                    @else
                        <span class="badge bg-light text-dark">
                            <i class="bi bi-person-badge me-1"></i>Team Member
                        </span>
                    @endif
                    <span class="text-white opacity-75 small">{{ $user->email }}</span>
                </div>
            </div>

            {{-- Details --}}
            <div class="card-body p-4">
                <dl class="row mb-0">

                    <dt class="col-sm-4 text-muted fw-normal"><i class="bi bi-person me-1"></i>Full Name</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $user->name }}</dd>

                    <dt class="col-sm-4 text-muted fw-normal"><i class="bi bi-envelope me-1"></i>Email</dt>
                    <dd class="col-sm-8">{{ $user->email }}</dd>

                    <dt class="col-sm-4 text-muted fw-normal"><i class="bi bi-shield me-1"></i>Role</dt>
                    <dd class="col-sm-8">
                        @if($user->role === 'pm')
                            <span class="badge bg-warning text-dark">Project Manager</span>
                        @else
                            <span class="badge bg-info text-dark">Team Member</span>
                        @endif
                    </dd>

                    <dt class="col-sm-4 text-muted fw-normal"><i class="bi bi-telephone me-1"></i>Phone</dt>
                    <dd class="col-sm-8">{{ $user->phone ?? '—' }}</dd>

                    <dt class="col-sm-4 text-muted fw-normal"><i class="bi bi-calendar me-1"></i>Member Since</dt>
                    <dd class="col-sm-8">{{ $user->created_at->format('d M Y') }}</dd>

                </dl>
            </div>

        </div>
    </div>
</div>

@endsection
