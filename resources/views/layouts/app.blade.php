<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FEMEMS — @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f0f4f8; }
        .sidebar {
            width: 250px; min-height: 100vh;
            background: #1a56db; position: fixed;
            top: 0; left: 0; z-index: 100;
            display: flex; flex-direction: column;
        }
        .sidebar-brand {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.15);
            color: white;
        }
        .sidebar-brand h5 { margin: 0; font-weight: 700; font-size: 1.1rem; }
        .sidebar-brand small { opacity: 0.75; font-size: 0.7rem; }
        .sidebar-nav { padding: 1rem 0; flex: 1; }
        .sidebar-nav .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 0.6rem 1.5rem;
            font-size: 0.875rem;
            display: flex; align-items: center; gap: 0.6rem;
            border-radius: 0;
            transition: all 0.15s;
        }
        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.active {
            background: rgba(255,255,255,0.15);
            color: white;
        }
        .sidebar-nav .nav-section {
            padding: 0.75rem 1.5rem 0.25rem;
            font-size: 0.7rem; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.08em;
            color: rgba(255,255,255,0.45);
        }
        .main-content { margin-left: 250px; min-height: 100vh; }
        .topbar {
            background: white; padding: 0.75rem 1.5rem;
            border-bottom: 1px solid #e5e7eb;
            display: flex; align-items: center;
            justify-content: space-between;
            position: sticky; top: 0; z-index: 99;
        }
        .topbar .user-info { font-size: 0.875rem; }
        .page-content { padding: 1.5rem; }
    </style>
</head>
<body>

    {{-- Sidebar --}}
    <div class="sidebar">
        <div class="sidebar-brand">
            <h5><i class="bi bi-clipboard2-pulse me-2"></i>FEMEMS</h5>
            <small>Medical Examination System</small>
        </div>
        <nav class="sidebar-nav">
            @include('components.sidebar')
        </nav>
    </div>

    {{-- Main --}}
    <div class="main-content">
        {{-- Topbar --}}
        <div class="topbar">
            <span class="fw-semibold text-dark">@yield('title', 'Dashboard')</span>
            <div class="user-info d-flex align-items-center gap-3">
                <span class="text-muted">
                    <i class="bi bi-person-circle me-1"></i>
                    {{ auth()->user()->name }}
                    <span class="badge bg-primary ms-1" style="font-size:0.65rem">
                        {{ auth()->user()->role?->display_name }}
                    </span>
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </button>
                </form>
            </div>
        </div>

        {{-- Page Content --}}
        <div class="page-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>