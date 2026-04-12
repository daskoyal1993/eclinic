@extends('layouts.app')

@section('content')

<div class="card shadow">

    <div class="mb-3 p-2">
        <span class="badge bg-dark">Total: {{ $totalCount }}</span>
        <span class="badge bg-warning text-dark">Pending: {{ $pendingCount }}</span>
        <span class="badge bg-success">Approved: {{ $approvedCount }}</span>
    </div>

    <div class="card-body">

        <h4>Manage Users</h4>

        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Gender</th>
                    <th>Height</th>
                    <th>Weight</th>
                    <th>Status</th>
                    <th>Prescription Image</th>
                    <th>Action</th>
                    <th>Approved At</th>
                </tr>
            </thead>

            <tbody>
            @foreach($questions as $question)

                @php
                    $answers = $question->answers;
                @endphp

                <tr>

                    <td>{{ $question->user->name }}</td>
                    <td>{{ $question->user->email }}</td>

                    <td>{{ $answers['gender'] ?? '' }}</td>

                    <td>
                        {{ $answers['height_ft'] ?? '' }} ft
                        {{ $answers['height_in'] ?? '' }} in
                    </td>

                    <td>{{ $answers['weight'] ?? '' }}</td>

                    {{-- STATUS --}}
                    <td>
                        @if($question->status == 'pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                        @elseif($question->status == 'approved')
                            <span class="badge bg-success">Approved</span>
                        @else
                            <span class="badge bg-primary">Prescribed</span>
                        @endif
                    </td>

                    {{-- PRESCRIPTION IMAGE --}}
                    <td>
                        @if($question->prescription_image)
                            <img src="{{ asset('storage/'.$question->prescription_image) }}"
                                 width="80"
                                 class="img-thumbnail">
                        @else
                            Not Assigned
                        @endif
                    </td>

                    {{-- ACTION --}}
                    <td>
                        @if($question->status == 'pending')
                            <form method="POST"
                                  action="{{ route('users.approve',$question->id) }}">
                                @csrf
                                <button class="btn btn-success btn-sm">
                                    Approve
                                </button>
                            </form>
                        @else
                            Approved
                        @endif
                    </td>

                    {{-- APPROVED TIME --}}
                    <td>
                        @if($question->approved_at)
                            {{ $question->approved_at->format('Y-m-d H:i') }}
                        @else
                            N/A
                        @endif
                    </td>

                </tr>

            @endforeach
            </tbody>
        </table>

    </div>
</div>

@endsection