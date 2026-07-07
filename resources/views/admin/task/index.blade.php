@extends('layouts.app')

@section('content')

<div class="container">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-between mb-3">

        <h3>Task List</h3>

        <a href="{{ route('tasks.create') }}" class="btn btn-primary">
            Add Task
        </a>

    </div>

    <table class="table table-bordered table-striped">

        <thead>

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

                    <a href="{{ route('tasks.show',$task->id) }}"
                       class="btn btn-info btn-sm">
                        View
                    </a>

                    <a href="{{ route('tasks.edit',$task->id) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('tasks.destroy',$task->id) }}"
                          method="POST"
                          style="display:inline">

                        @csrf

                        @method('DELETE')

                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete Task?')">

                            Delete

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

@endsection