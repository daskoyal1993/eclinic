@extends('layouts.app')

@section('content')

<div class="card shadow">
    <div class="card-body">

        <h4>Manage Users</h4>

        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Gender</th>
                    <th>Height</th>
                    <th>Weight</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($questions as $question)

                    @php
                        $answers = json_decode($question->answers, true);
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

                        <td>{{ $question->status }}</td>
                        <td>
                        @if($question->prescription_image)

                            <img src="{{ asset('storage/'.$question->prescription_image) }}"
                                width="100"
                                class="img-thumbnail">

                        @else
                            Not Assigned
                        @endif
                        </td>

                        <td>
                            @if($question->status == 'pending')
                                <form method="POST"
                                      action="/users/{{ $question->id }}/approve">
                                    @csrf
                                    <button class="btn btn-success btn-sm">
                                        Approve
                                    </button>
                                </form>
                            @else
                                Approved
                            @endif
                        </td>
                    </tr>

                @endforeach
            </tbody>
        </table>

    </div>
</div>

@endsection