@extends('layouts.app')
@section('title', 'Patient Dashboard')
@section('content')
<h6 class="text-muted">Welcome, {{ auth()->user()->name }}</h6>
<p class="text-muted">Patient dashboard — modules coming soon.</p>
@endsection