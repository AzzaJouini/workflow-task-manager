@extends('layouts.app')

@section('title', 'Login — WorkFlow')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="w-100" style="max-width: 400px;">

        <div class="card shadow-sm border-0">
            <div class="card-body p-4 p-md-5">

                {{-- Header --}}
                <div class="text-center mb-4">
                    <i class="bi bi-kanban-fill text-primary" style="font-size: 2.5rem;"></i>
                    <h4 class="fw-bold mt-2 mb-0">Welcome Back</h4>
                    <p class="text-muted small">Sign in to your WorkFlow account</p>
                </div>

                {{-- Errors --}}
                @if($errors->any())
                <div class="alert alert-danger d-flex align-items-start gap-2 py-2">
                    <i class="bi bi-exclamation-triangle-fill mt-1 flex-shrink-0"></i>
                    <ul class="mb-0 ps-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                {{-- Form --}}
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="you@example.com"
                            required
                            autofocus
                        >
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="••••••••"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Login
                    </button>
                </form>

            </div>
        </div>

    </div>
</div>
@endsection
