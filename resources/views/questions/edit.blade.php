@extends('layouts.app')

@section('content')

<div class="card shadow">
    <div class="card-body">

        <h4>Health Questionnaire</h4>

        <form method="POST" action="{{ route('questions.store') }}">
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
                <textarea name="symptoms" class="form-control">{{ old('symptoms', $answers['symptoms'] ?? '') }}</textarea>
            </div>

            <div class="mb-3">
                <label>Step 2: Current Medications</label>
                <textarea name="current_medications" class="form-control">{{ old('current_medications', $answers['current_medications'] ?? '') }}</textarea>
            </div>

            <div class="mb-3">
                <label>Step 3: Gender</label>
                <input type="radio" name="gender" value="male"
                {{ (old('gender', $answers['gender'] ?? '') == 'male') ? 'checked' : '' }}>
                Male

                <input type="radio" name="gender" value="female"
                {{ (old('gender', $answers['gender'] ?? '') == 'female') ? 'checked' : '' }}>
                Female
            </div>
            <div class="mb-3">
                <label>Step 4: Height</label>
                <input type="text" name="height_ft"
                value="{{ old('height_ft', $answers['height_ft'] ?? '') }}">

                <input type="text" name="height_in"
                value="{{ old('height_in', $answers['height_in'] ?? '') }}">

            </div>
            <div class="mb-3">
                <label>Step 5: Weight</label>
                <input type="text" name="weight"
                value="{{ old('weight', $answers['weight'] ?? '') }}">

            </div>
            <div class="mb-3">
                <label>Step 6: Goal Weight</label>
                <input type="text" name="goal_weight"
                value="{{ old('goal_weight', $answers['goal_weight'] ?? '') }}">

            </div>

            <button class="btn btn-primary">Submit</button>
        </form>

    </div>
</div>

@endsection
