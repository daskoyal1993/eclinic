<!DOCTYPE html>
<html>
<head>
    <title>Register - Smart eClinic</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
@include('layouts.header')
<div class="container mt-5">
    <div class="card shadow col-md-6 mx-auto">
        <div class="card-body">

            <h3 class="text-center mb-4">Register</h3>

            <form method="POST" action="{{ route('register.store') }}">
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
                    <label>Name</label>
                    <input type="text" name="name" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Select Role</label>
                    <select name="role" class="form-control">
                        <option value="user">User</option>
                        <option value="doctor">Doctor</option>
                    </select>
                </div>

                <button class="btn btn-primary w-100">Register</button>

                <div class="mt-3 text-center">
                    <a href="{{ url('/login') }}">Already have account?</a>
                </div>
            </form>

        </div>
    </div>
</div>

</body>
</html>
