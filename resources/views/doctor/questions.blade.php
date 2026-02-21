@extends('layouts.php')

@section('content')
<h4>Pending Questions</h4>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        @foreach($questions as $question)
           <tr>
               <td>{{ $question->id }}</td>
               <td>{{ $question->user->name }}</td>
               <td>{{ $question->status }}</td>
               <td>
                <a href="/doctor/questions/{{ $question->id }}" class="btn btn-sm btn-primary">
                    View
                </a>
            </td>
           </tr>
        @endforeach
    </tbody>
</table>
@endsection



