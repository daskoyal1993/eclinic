@extends('layouts.app')

@section('content')

<h4>Approved Patients</h4>

<table class="table">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Height</th>
            <th>Weight</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
    @foreach($patients as $patient)

        @php
            $answers = json_decode($patient->answers, true);
        @endphp

        <tr>
            <td>{{ $patient->user->name }}</td>
            <td>{{ $patient->user->email }}</td>

            <td>
                {{ $answers['height_ft'] ?? '' }} ft
                {{ $answers['height_in'] ?? '' }} in
            </td>

            <td>{{ $answers['weight'] ?? '' }}</td>

            <td>
                <a href="/doctor/prescription/{{ $patient->id }}"
                   class="btn btn-primary btn-sm">
                    Assign Prescription
                </a>
            </td>
        </tr>

    @endforeach
    </tbody>
</table>

@endsection
