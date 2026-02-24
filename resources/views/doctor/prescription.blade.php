@extends('layouts.app')

@section('content')

<div class="card shadow">
    <div class="card-body">

        <h4>Assign Prescription</h4>

        @php
            $answers = json_decode($question->answers, true);
        @endphp

        <!-- Patient Info -->
        <div class="mb-4">
            <h5>Patient Details</h5>

            <p><strong>Name:</strong> {{ $question->user->name }}</p>
            <p><strong>Email:</strong> {{ $question->user->email }}</p>

            <p><strong>Gender:</strong> {{ $answers['gender'] ?? '' }}</p>

            <p><strong>Height:</strong>
                {{ $answers['height_ft'] ?? '' }} ft
                {{ $answers['height_in'] ?? '' }} in
            </p>

            <p><strong>Weight:</strong> {{ $answers['weight'] ?? '' }}</p>
            <p><strong>Goal Weight:</strong> {{ $answers['goal_weight'] ?? '' }}</p>

            <p><strong>Symptoms:</strong>
                {{ $answers['symptoms'] ?? '' }}
            </p>

            <p><strong>Current Medications:</strong>
                {{ $answers['current_medications'] ?? '' }}
            </p>
        </div>

        <!-- Upload Prescription -->
        <form method="POST"
              action="/doctor/prescription/{{ $question->id }}"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">
                <label>Upload Prescription Image</label>
                <input type="file"
                       name="prescription_image"
                       class="form-control"
                       required>
            </div>

            <button class="btn btn-primary">
                Upload Prescription
            </button>
        </form>

        <!-- Show existing prescription -->
        @if($question->prescription_image)
            <div class="mt-4">
                <h5>Existing Prescription</h5>

                <img src="{{ asset('storage/'.$question->prescription_image) }}"
                     width="300"
                     class="img-thumbnail">
            </div>
        @endif

    </div>
</div>

@endsection