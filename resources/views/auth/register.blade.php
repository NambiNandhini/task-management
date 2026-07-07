<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        body{
            background: linear-gradient(135deg,#4e73df,#1cc88a);
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            font-family:Arial, Helvetica, sans-serif;
        }

        .register-card{
            width:100%;
            max-width:430px;
            border:none;
            border-radius:15px;
            box-shadow:0 15px 35px rgba(0,0,0,.2);
        }

        .card-header{
            background:#4e73df;
            color:#fff;
            text-align:center;
            border-radius:15px 15px 0 0 !important;
            padding:20px;
        }

        .form-control{
            height:50px;
            border-radius:10px;
        }

        .input-group-text{
            border-radius:10px 0 0 10px;
            background:#f8f9fa;
        }

        .btn-register{
            height:50px;
            border-radius:10px;
            font-size:18px;
            font-weight:bold;
        }

        .login-link{
            text-decoration:none;
            font-weight:600;
        }

        .login-link:hover{
            text-decoration:underline;
        }
    </style>
</head>
<body>

<div class="card register-card">
    <div class="card-header">
        <h2><i class="bi bi-person-plus-fill"></i> Register</h2>
        <p class="mb-0">Create your account</p>
    </div>

    <div class="card-body p-4">

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

       <form method="POST" action="{{ route('register.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-person"></i>
                    </span>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        placeholder="Enter your name"
                        value="{{ old('name') }}"
                        required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-envelope"></i>
                    </span>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Enter your email"
                        value="{{ old('email') }}"
                        required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </span>
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter your password"
                        required>
                </div>
            </div>
   <div class="mb-4">
    <label for="role" class="form-label">Role</label>

    <div class="input-group">
        <span class="input-group-text">
            <i class="bi bi-person-badge-fill"></i>
        </span>

        <select name="role" id="role" class="form-select" required>
            <option value="">-- Select Role --</option>
            <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>
                User
            </option>
            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>
                Admin
            </option>
        </select>
    </div>
</div>
            <button class="btn btn-primary btn-register w-100">
                <i class="bi bi-person-check-fill"></i>
                Register
            </button>
        </form>

        <hr>

        <div class="text-center">
            Already have an account?
            <a href="{{ route('login') }}" class="login-link">
                Login
            </a>
        </div>

    </div>
</div>

</body>
</html>