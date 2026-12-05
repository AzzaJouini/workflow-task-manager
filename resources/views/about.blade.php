@extends('layouts.app')

@section('title', 'About WorkFlow')

@section('content')

{{-- Hero --}}
<div class="rounded-4 overflow-hidden mb-5"
     style="background: linear-gradient(135deg, #0d1117 0%, #0d6efd 100%); min-height: 280px;">
    <div class="d-flex flex-column align-items-center justify-content-center text-center text-white px-4 py-5"
         style="min-height: 280px;">
        <i class="bi bi-kanban-fill mb-3" style="font-size: 3rem; filter: brightness(1.5);"></i>
        <h1 class="fw-bold display-6 mb-2">About WorkFlow</h1>
        <p class="lead opacity-75 mb-0" style="max-width: 480px;">
            Empowering teams to do their best work.
        </p>
    </div>
</div>

{{-- Mission & Vision --}}
<div class="row g-4 mb-5">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                        <i class="bi bi-bullseye fs-4 text-primary"></i>
                    </div>
                    <h5 class="fw-bold mb-0">Our Mission</h5>
                </div>
                <p class="text-muted mb-0">
                    WorkFlow was built to help teams stay organized, focused, and productive. We believe that
                    managing projects and tasks should be straightforward — not a chore. Our mission is to
                    remove friction from teamwork so that every member can concentrate on what truly matters:
                    delivering great results.
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="bg-success bg-opacity-10 rounded-3 p-3">
                        <i class="bi bi-eye fs-4 text-success"></i>
                    </div>
                    <h5 class="fw-bold mb-0">Our Vision</h5>
                </div>
                <p class="text-muted mb-0">
                    We believe every team — regardless of size — deserves simple and powerful tools to manage
                    their work. Our vision is a workplace where project managers and team members are always
                    in sync, deadlines are met with confidence, and progress is transparent to everyone
                    involved.
                </p>
            </div>
        </div>
    </div>
</div>

{{-- What We Offer --}}
<h4 class="fw-bold text-center mb-2">What We Offer</h4>
<p class="text-muted text-center mb-4">Everything your team needs, nothing it doesn't.</p>

<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 text-center p-2">
            <div class="card-body py-4">
                <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                     style="width: 64px; height: 64px;">
                    <i class="bi bi-folder2-open fs-3 text-primary"></i>
                </div>
                <h5 class="fw-bold mb-2">Organized Projects</h5>
                <p class="text-muted mb-0">Create, categorize, and track projects from inception to delivery. Keep every initiative visible and on schedule.</p>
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
                <p class="text-muted mb-0">Break work down into clear, assignable tasks. Monitor progress at a glance and never let anything slip through the cracks.</p>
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
                <p class="text-muted mb-0">Assign roles, delegate tasks, and keep your whole team aligned. WorkFlow makes collaboration effortless and transparent.</p>
            </div>
        </div>
    </div>
</div>

{{-- Call to action --}}
<div class="card border-0 shadow-sm text-center py-5 mb-2"
     style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
    <div class="card-body">
        <h4 class="fw-bold mb-2">Want to know more?</h4>
        <p class="text-muted mb-4">We'd love to hear from you. Reach out and let's start a conversation.</p>
        <a href="{{ route('contact') }}" class="btn btn-primary btn-lg px-5 fw-semibold">
            <i class="bi bi-envelope me-2"></i>Get In Touch
        </a>
    </div>
</div>

@endsection
