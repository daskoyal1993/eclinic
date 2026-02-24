@extends('layouts.app')

@section('content')

<div class="card shadow">
    <div class="card-body">

        <h4>My Prescription</h4>

        @if($question && $question->prescription_image)

            <img src="{{ asset('storage/'.$question->prescription_image) }}"
                 width="400"
                 class="img-thumbnail">

        @else
            <p>No prescription assigned yet.</p>
        @endif

    </div>
</div>

@endsection