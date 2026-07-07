@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>
            <i class="bi bi-speedometer2"></i>
            Dashboard
        </h2>

        <a href="{{ route('tasks.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add Task
        </a>

    </div>

    <!-- Dashboard Cards -->
    <div class="row">

        <div class="col-lg-3 col-md-6 mb-3">

            <div class="card bg-primary text-white shadow">

                <div class="card-body">

                    <h5>Total Users</h5>

                    <h2>{{ $totalUsers }}</h2>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6 mb-3">

            <div class="card bg-success text-white shadow">

                <div class="card-body">

                    <h5>Total Tasks</h5>

                    <h2>{{ $totalTasks }}</h2>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6 mb-3">

            <div class="card bg-warning shadow">

                <div class="card-body">

                    <h5>Pending</h5>

                    <h2>{{ $pendingTasks }}</h2>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6 mb-3">

            <div class="card bg-info text-white shadow">

                <div class="card-body">

                    <h5>Completed</h5>

                    <h2>{{ $completedTasks }}</h2>

                </div>

            </div>

        </div>

    </div>

    <!-- Recent Tasks -->

    <div class="card shadow mt-4">

        <div class="card-header bg-dark text-white">

            <h5 class="mb-0">
                <i class="bi bi-list-task"></i>
                Recent Tasks
            </h5>

        </div>

        <div class="card-body">

            @if(session('success'))

                <div class="alert alert-success">

                    {{ session('success') }}

                </div>

            @endif

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="table-dark">

                    <tr>

                        <th>ID</th>

                        <th>User</th>

                        <th>Title</th>

                        <th>Priority</th>

                        <th>Status</th>

                        <th>Due Date</th>

                        <th width="170">Action</th>

                    </tr>

                    </thead>

                    <tbody>

                    @forelse($tasks as $task)

                        <tr>

                            <td>{{ $task->id }}</td>

                            <td>{{ $task->user->name }}</td>

                            <td>{{ $task->title }}</td>

                            <td>
                                <span class="badge bg-primary">
                                    {{ $task->priority }}
                                </span>
                            </td>

                            <td>

                                @if($task->status == 'Completed')

                                    <span class="badge bg-success">
                                        {{ $task->status }}
                                    </span>

                                @elseif($task->status == 'Pending')

                                    <span class="badge bg-warning text-dark">
                                        {{ $task->status }}
                                    </span>

                                @else

                                    <span class="badge bg-info">
                                        {{ $task->status }}
                                    </span>

                                @endif

                            </td>

                            <td>{{ $task->due_date }}</td>

                            <td>

                                <a href="{{ route('tasks.edit',$task->id) }}"
                                   class="btn btn-warning btn-sm">

                                    <i class="bi bi-pencil"></i>

                                </a>

                                <form action="{{ route('tasks.destroy',$task->id) }}"
                                      method="POST"
                                      class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm"
                                            onclick="return confirm('Delete this task?')">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="text-center">

                                No Tasks Found

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection