@extends('layouts.app')
@section('title', 'Clinic Admin Dashboard')
@section('content')
<h6 class="text-muted">Welcome, {{ auth()->user()->name }}</h6>
<p class="text-muted">Clinic Admin dashboard — modules coming soon.</p>
@endsection