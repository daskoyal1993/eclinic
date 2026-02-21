@extends('layouts.app')

@section('content')

<h4>Question Details</h4>

<p><strong>User:</strong> {{ $question->user->name }}</p>

<hr>

<h5>Answers:</h5>

<ul>
@foreach($question->answers as $key => $value)
    <li><strong>{{ ucfirst($key) }}:</strong> {{ $value }}</li>
@endforeach
</ul>

<hr>

<form method="POST" action="/doctor/questions/{{ $question->id }}/prescribe">
    @csrf

    <div class="mb-3">
        <label>Prescription Notes</label>
        <textarea name="notes" class="form-control"></textarea>
    </div>

    <button class="btn btn-success">Mark as Reviewed</button>
</form>

@endsection
