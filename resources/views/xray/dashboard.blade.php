@extends('layouts.app')
@section('title', 'X-Ray Technician Dashboard')
@section('content')
<h6 class="text-muted">Welcome, {{ auth()->user()->name }}</h6>
<p class="text-muted">X-Ray dashboard — modules coming soon.</p>
@endsection