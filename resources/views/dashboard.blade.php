@extends('layouts.app')

@section('content')

<div class="card shadow">
    <div class="card-body">

        {{-- Success Message --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <h3>Welcome to Dashboard</h3>

        <p>You are logged in as <strong>{{ auth()->user()->role }}</strong></p>

        <hr>

        <h4>Notifications</h4>

        @forelse(auth()->user()->notifications as $notification)

            <div class="alert alert-info">
                {{ $notification->data['message'] }}
            </div>

        @empty

            <p>No notifications available.</p>

        @endforelse

    </div>
</div>

@endsection