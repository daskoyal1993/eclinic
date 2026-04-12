<!DOCTYPE html>
<html>
<head>
    <title>Qualification - Basic Info</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
@include('layouts.header')
<div class="container mt-5">
    <div class="card shadow col-md-6 mx-auto">
        <div class="card-body">

            <h4 class="mb-4">Step 2: Basic Information</h4>

            <form method="POST" action="{{ url('/qualify/basic-info') }}" novalidate>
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
                    <label>Full Name</label>
                    <input type="text" name="name" class="form-control" >
                </div>

                <div class="mb-3">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" >
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" >
                </div>

                <button class="btn btn-success w-100">
                    Create Account & Continue
                </button>
            </form>


        </div>
    </div>
</div>

</body>
</html>
