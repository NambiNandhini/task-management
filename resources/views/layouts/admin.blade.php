<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>

        body{
            background:#f4f6f9;
        }

        .sidebar{
            width:250px;
            height:100vh;
            position:fixed;
            left:0;
            top:0;
            background:#343a40;
        }

        .sidebar a{
            color:#fff;
            text-decoration:none;
            display:block;
            padding:15px;
        }

        .sidebar a:hover{
            background:#0d6efd;
        }

        .content{
            margin-left:250px;
            padding:20px;
        }

        .navbar{
            margin-left:250px;
        }

        .card-box{
            border-radius:10px;
            color:#fff;
            padding:20px;
        }

    </style>

</head>

<body>

<div class="sidebar">

    <h3 class="text-center text-white mt-3">
        Task Management
    </h3>

    <hr class="text-white">

    <a href="{{ route('admin.dashboard') }}">
        <i class="bi bi-speedometer2"></i>
        Dashboard
    </a>

    <a href="{{ route('tasks.index') }}">
        <i class="bi bi-list-task"></i>
        Tasks
    </a>

</div>

<nav class="navbar navbar-dark bg-dark">

    <div class="container-fluid">

        <span class="navbar-brand">
            <!-- Task Management System -->
        </span>

        <div class="text-white">

            {{ Auth::user()->name }}

            <form action="{{ route('logout') }}"
                  method="POST"
                  class="d-inline">

                @csrf

                <button class="btn btn-danger btn-sm">

                    Logout

                </button>

            </form>

        </div>

    </div>

</nav>

<div class="content">

    @yield('content')

</div>

</body>

</html>