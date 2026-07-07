<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        body{
            margin:0;
            padding:0;
            background:linear-gradient(135deg,#4e73df,#1cc88a);
            font-family:Arial, Helvetica, sans-serif;
            min-height:100vh;
        }

        .dashboard-card{
            border:none;
            border-radius:15px;
            box-shadow:0 15px 35px rgba(0,0,0,.2);
        }

        .welcome-icon{
            font-size:70px;
            color:#4e73df;
        }

        .btn{
            border-radius:10px;
        }
    </style>
</head>
<body>

<!-- Full Width Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow py-3">
    <div class="container-fluid">

        <a class="navbar-brand" href="#">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="ms-auto d-flex align-items-center">

            <span class="text-white me-3">
                <i class="bi bi-person-circle"></i>
                {{ Auth::user()->name }}
            </span>

            <form action="{{ url('/logout') }}" method="POST">
                @csrf
                <button class="btn btn-danger">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>

        </div>

    </div>
</nav>
    <!-- Dashboard Card -->
    <div class="row justify-content-center">

     <div class="container py-5">

    <div class="card dashboard-card">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <h3>
                    <i class="bi bi-list-task"></i>
                    Task Management
                </h3>

                <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i>
                    Add Task
                </a>

            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <table class="table table-bordered table-hover">

                <thead class="table-dark">

                    <tr>

                        <th>ID</th>
                        <th>User</th>
                        <th>Title</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th width="180">Action</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($tasks as $task)

                        <tr>

                            <td>{{ $task->id }}</td>

                            <td>{{ $task->user->name }}</td>

                            <td>{{ $task->title }}</td>

                            <td>{{ $task->priority }}</td>

                            <td>{{ $task->status }}</td>

                            <td>{{ $task->due_date }}</td>

                            <td>

                                <a href="{{ route('tasks.edit',$task->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('tasks.destroy',$task->id) }}"
                                      method="POST"
                                      class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm"
                                            onclick="return confirm('Delete this task?')">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="text-center">
                                No Tasks Available
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>
</div>

</body>
</html>