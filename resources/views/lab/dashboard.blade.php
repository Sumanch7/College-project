@extends('layouts.app')
@section('title', 'Lab Technician Dashboard')
@section('content')
<h6 class="text-muted">Welcome, {{ auth()->user()->name }}</h6>
<p class="text-muted">Lab dashboard — modules coming soon.</p>
@endsection