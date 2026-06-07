@extends('layouts.app')
@section('title', 'Super Admin Dashboard')

@section('content')
<div class="row g-3">
    <div class="col-12">
        <h6 class="text-muted fw-normal">Welcome back, {{ auth()->user()->name }}</h6>
    </div>

    {{-- Stat Cards --}}
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 bg-primary bg-opacity-10">
                    <i class="bi bi-people fs-4 text-primary"></i>
                </div>
                <div>
                    <div class="fw-bold fs-5">0</div>
                    <div class="text-muted small">Total Users</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 bg-success bg-opacity-10">
                    <i class="bi bi-person-vcard fs-4 text-success"></i>
                </div>
                <div>
                    <div class="fw-bold fs-5">0</div>
                    <div class="text-muted small">Total Patients</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 bg-warning bg-opacity-10">
                    <i class="bi bi-calendar-check fs-4 text-warning"></i>
                </div>
                <div>
                    <div class="fw-bold fs-5">0</div>
                    <div class="text-muted small">Appointments Today</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 bg-info bg-opacity-10">
                    <i class="bi bi-award fs-4 text-info"></i>
                </div>
                <div>
                    <div class="fw-bold fs-5">0</div>
                    <div class="text-muted small">Certificates Issued</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection