<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'WorkFlow')</title>

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            min-height: 100vh;
            background-color: #f0f2f5;
        }

        /* Sidebar */
        #sidebar {
            width: 240px;
            min-height: calc(100vh - 56px);
            background-color: #212529;
            flex-shrink: 0;
        }

        #sidebar .nav-link {
            color: #adb5bd;
            padding: 0.6rem 1.25rem;
            border-radius: 0.375rem;
            margin: 2px 8px;
            transition: background-color 0.15s, color 0.15s;
        }

        #sidebar .nav-link:hover,
        #sidebar .nav-link.active {
            background-color: #0d6efd;
            color: #fff;
        }

        #sidebar .nav-link i {
            width: 20px;
            text-align: center;
        }

        #sidebar .sidebar-heading {
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #6c757d;
            padding: 0.75rem 1.25rem 0.25rem;
        }

        /* Main content */
        #main-content {
            flex: 1;
            overflow-x: hidden;
        }

        /* Scrollbar for sidebar on smaller viewports */
        #sidebar {
            overflow-y: auto;
        }
    </style>

    @stack('styles')
</head>
<body>

    <!-- Top Navbar -->
    <nav class="navbar navbar-dark bg-dark sticky-top px-3" style="height: 56px;">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ url('/') }}">
            <i class="bi bi-kanban-fill fs-5 text-primary"></i>
            WorkFlow
        </a>

        @auth
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('profile.show') }}" class="text-light text-decoration-none small d-none d-md-inline">
                <i class="bi bi-person-circle me-1"></i>{{ Auth::user()->name }}
            </a>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </button>
            </form>
        </div>
        @else
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('about') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-info-circle me-1"></i>About
            </a>
            <a href="{{ route('contact') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-envelope me-1"></i>Contact
            </a>
            <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light">
                <i class="bi bi-box-arrow-in-right me-1"></i>Login
            </a>
        </div>
        @endauth
    </nav>

    <!-- Page body: sidebar + content -->
    <div class="d-flex">

        @auth
        <!-- Sidebar -->
        <nav id="sidebar" class="d-flex flex-column py-3 gap-1">

            <span class="sidebar-heading">Main</span>
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard
            </a>
            <a href="{{ route('profile.show') }}"
               class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="bi bi-person me-2"></i>My Profile
            </a>
            <a href="{{ route('home') }}"
               class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                <i class="bi bi-house-door me-2"></i>Home
            </a>

            <span class="sidebar-heading mt-2">Pages</span>
            <a href="{{ route('about') }}"
               class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">
                <i class="bi bi-info-circle me-2"></i>About
            </a>
            <a href="{{ route('contact') }}"
               class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">
                <i class="bi bi-envelope me-2"></i>Contact
            </a>

            @if(Auth::user()->role === 'pm')
            <span class="sidebar-heading mt-2">Management</span>
            <a href="{{ route('users.index') }}"
               class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="bi bi-people me-2"></i>Users
            </a>
            <a href="{{ route('projects.index') }}"
               class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}">
                <i class="bi bi-folder me-2"></i>Projects
            </a>
            <a href="{{ route('tasks.index') }}"
               class="nav-link {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
                <i class="bi bi-check2-square me-2"></i>Tasks
            </a>
            @endif

            @if(Auth::user()->role === 'member')
            <span class="sidebar-heading mt-2">My Work</span>
            <a href="{{ route('tasks.index') }}"
               class="nav-link {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
                <i class="bi bi-check2-square me-2"></i>My Tasks
            </a>
            @endif

        </nav>
        @endauth

        <!-- Main Content -->
        <main id="main-content" class="p-4">

            {{-- Session success message --}}
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            {{-- Validation errors --}}
            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <strong>Please fix the following errors:</strong>
                </div>
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @yield('content')

        </main>

    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>
</html>
