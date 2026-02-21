@extends('layouts.app')

@section('content')

<div class="card shadow">
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <h3>Welcome to Dashboard</h3>
        <p>You are logged in as <strong>{{ auth()->user()->role }}</strong></p>
    </div>
</div>

@endsection
