<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Management System</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">

            <a class="navbar-brand" href="#">Task Management</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                @auth

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            Welcome, {{ Auth::user()->name }}
                        </a>
                    </li>

                    @if(Auth::user()->role == 'admin')

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('tasks.index') }}">
                                Tasks
                            </a>
                        </li>

                    @else

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('user.dashboard') }}">
                                My Tasks
                            </a>
                        </li>

                    @endif

                    <li class="nav-item">

                        <form action="{{ url('/logout') }}" method="POST">
                            @csrf

                            <button type="submit" class="btn btn-danger btn-sm mt-1">
                                Logout
                            </button>

                        </form>

                    </li>

                </ul>

                @endauth

            </div>

        </div>
    </nav>

    <!-- Page Content -->
    <div class="container mt-4">

        @yield('content')

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>