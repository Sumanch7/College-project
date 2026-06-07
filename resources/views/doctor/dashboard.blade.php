@extends('layouts.app')
@section('title', 'Doctor Dashboard')
@section('content')
<h6 class="text-muted">Welcome, Dr. {{ auth()->user()->name }}</h6>
<p class="text-muted">Doctor dashboard — modules coming soon.</p>
@endsection