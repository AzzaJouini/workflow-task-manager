@extends('layouts.app')

@section('title', 'WorkFlow — Manage Projects & Tasks')

@section('content')

{{-- Hero section --}}
<div class="rounded-4 overflow-hidden mb-5"
     style="background: linear-gradient(135deg, #0d1117 0%, #0d6efd 100%); min-height: 420px;">
    <div class="d-flex flex-column align-items-center justify-content-center text-center text-white px-4 py-5"
         style="min-height: 420px;">
        <div class="mb-3">
            <i class="bi bi-kanban-fill text-primary" style="font-size: 3.5rem; filter: brightness(1.5);"></i>
        </div>
        <h1 class="fw-bold display-5 mb-3">
            Manage Projects.<br>Track Tasks.<br>Deliver Results.
        </h1>
        <p class="lead mb-4 opacity-75" style="max-width: 520px;">
            WorkFlow is a simple and powerful project management tool for teams.
        </p>
        <div class="d-flex gap-3 flex-wrap justify-content-center">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg px-5 fw-semibold">
                    <i class="bi bi-speedometer2 me-2"></i>Go to Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-5 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Login
                </a>
            @endauth
        </div>
    </div>
</div>

{{-- Features section --}}
<div class="mb-5">
    <h2 class="fw-bold text-center mb-2">Everything your team needs</h2>
    <p class="text-muted text-center mb-4">Built for project managers and team members alike.</p>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 text-center p-2">
                <div class="card-body py-4">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                         style="width: 64px; height: 64px;">
                        <i class="bi bi-kanban fs-3 text-primary"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Project Management</h5>
                    <p class="text-muted mb-0">Create and organize projects with ease. Track progress from start to finish.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 text-center p-2">
                <div class="card-body py-4">
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                         style="width: 64px; height: 64px;">
                        <i class="bi bi-check2-square fs-3 text-success"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Task Tracking</h5>
                    <p class="text-muted mb-0">Assign and monitor tasks across your team. Keep everyone on the same page.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 text-center p-2">
                <div class="card-body py-4">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                         style="width: 64px; height: 64px;">
                        <i class="bi bi-people fs-3 text-warning"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Team Collaboration</h5>
                    <p class="text-muted mb-0">Manage your team members and their roles. Work together seamlessly.</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Footer --}}
<footer class="text-center text-muted py-4 border-top small">
    WorkFlow &copy; 2025. Built with Laravel &amp; Bootstrap.
</footer>

@endsection
