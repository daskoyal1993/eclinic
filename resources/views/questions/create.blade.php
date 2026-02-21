@extends('layouts.app')

@section('content')

<div class="card shadow">
    <div class="card-body">

        <h4>Health Questionnaire</h4>

        <form method="POST" action="/questions/store">
            @csrf

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mb-3">
                <label>Step 1: Describe Your Symptoms</label>
                <textarea name="symptoms" class="form-control"></textarea>
            </div>

            <div class="mb-3">
                <label>Step 2: Current Medications</label>
                <textarea name="current_medications" class="form-control"></textarea>
            </div>

            <div class="mb-3">
                <label>Step 3: Additional Information</label>
                <textarea name="description" class="form-control"></textarea>
            </div>

            <button class="btn btn-primary">Submit</button>
        </form>

    </div>
</div>

@endsection
