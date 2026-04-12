@extends('layouts.app')

@section('content')

<div class="card shadow">
    <div class="card-body">

        <h3 class="mb-4">My Health Questions</h3>

@foreach($questions as $question)

<div class="card mb-3 shadow-sm border-0">
    <div class="card-body d-flex justify-content-between align-items-center">

        {{-- LEFT SIDE --}}
        <div>
            <h5 class="mb-1">
                Question #{{ $question->id }}
            </h5>

            {{-- SHOW QUESTION ANSWERS --}}
            <p class="mb-1">
                <strong>Symptoms:</strong>
                {{ $question->answers['symptoms'] ?? '-' }}
            </p>

            <p class="mb-1">
                <strong>Medication:</strong>
                {{ $question->answers['current_medications'] ?? '-' }}
            </p>

            <p class="mb-1">
                <strong>Weight:</strong>
                {{ $question->answers['weight'] ?? '-' }}
            </p>
            <p class="mb-1">
                <strong>Goal Weight:</strong>
                {{ $question->answers['goal_weight'] ?? '-' }}
            </p>
            <p class="mb-1">
                <strong>Gender:</strong>
                {{ $question->answers['gender'] ?? '-' }}
            </p>
            <p class="mb-1">
                <strong>Height:</strong>
                {{ ($question->answers['height_ft'] ?? '-') }}'{{ ($question->answers['height_in'] ?? '-') }}
            </p>

            <small class="text-muted">
                {{ $question->created_at->format('d M Y h:i A') }}
            </small>
        </div>

        {{-- RIGHT SIDE --}}
        <div class="d-flex align-items-center gap-2">

            {{-- STATUS BADGE --}}
            @if($question->status == 'pending')
                <span class="badge bg-warning text-dark">Pending</span>
            @elseif($question->status == 'approved')
                <span class="badge bg-success">Approved</span>
            @else
                <span class="badge bg-primary">Prescribed</span>
            @endif



            {{-- EDIT ONLY IF PENDING
            @if($question->status == 'pending')
                <a href="/questions/{{ $question->id }}/edit"
                   class="btn btn-sm btn-outline-success">

                    Edit
                </a>
            @endif  --}}

            @can('update', $question)

                <a href="{{ route('questions.edit', $question->id) }}"
                   class="btn btn-sm btn-outline-success">
                    Edit
                </a>
            @endcan

        </div>

    </div>
</div>

@endforeach

    </div>
</div>

@endsection