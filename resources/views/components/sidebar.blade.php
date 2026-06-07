@php $role = auth()->user()->role?->name; @endphp

@if($role === 'super_admin')
    <div class="nav-section">Main</div>
    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

@elseif($role === 'clinic_admin')
    <div class="nav-section">Main</div>
    <a href="{{ route('clinic.dashboard') }}" class="nav-link {{ request()->routeIs('clinic.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

@elseif($role === 'doctor')
    <div class="nav-section">Main</div>
    <a href="{{ route('doctor.dashboard') }}" class="nav-link {{ request()->routeIs('doctor.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

@elseif($role === 'lab_technician')
    <div class="nav-section">Main</div>
    <a href="{{ route('lab.dashboard') }}" class="nav-link {{ request()->routeIs('lab.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

@elseif($role === 'xray_technician')
    <div class="nav-section">Main</div>
    <a href="{{ route('xray.dashboard') }}" class="nav-link {{ request()->routeIs('xray.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

@elseif($role === 'manpower_agency')
    <div class="nav-section">Main</div>
    <a href="{{ route('agency.dashboard') }}" class="nav-link {{ request()->routeIs('agency.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

@elseif($role === 'patient')
    <div class="nav-section">Main</div>
    <a href="{{ route('patient.dashboard') }}" class="nav-link {{ request()->routeIs('patient.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
@endif