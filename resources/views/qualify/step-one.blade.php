<!DOCTYPE html>
<html>
<head>
    <title>Qualification - Step 1</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
@include('layouts.header')
<div class="container mt-5">
    <div class="card shadow col-md-6 mx-auto">
        <div class="card-body">

            <h4 class="mb-4">Step 1: Health Questions</h4>


            <form method="POST" action="{{ url('/qualify/step-one') }}">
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
                    <label>Describe Your Symptoms</label>
                    <textarea name="symptoms" class="form-control" required></textarea>
                </div>

                <div class="mb-3">
                    <label>Current Medications</label>
                    <textarea name="current_medications" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Gender</label><br>

                    <input type="radio" name="gender" value="male" required> Male
                    <input type="radio" name="gender" value="female" required> Female
                </div>
                <div class="mb-3">
                    <label class="form-label">Height</label>

                    <div style="display:flex; gap:10px;">
                        <input type="number"
                            name="height_ft"
                            class="form-control"
                            placeholder="Feet"
                            required>

                        <input type="number"
                            name="height_in"
                            class="form-control"
                            placeholder="Inches"
                            required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Weight (kg)</label>
                    <input type="text" name="weight" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Goal Weight (kg)</label>
                    <input type="text" name="goal_weight" class="form-control" required>
                </div>

                <button class="btn btn-primary w-100">Next</button>

            </form>

        </div>
    </div>
</div>

</body>
</html>
