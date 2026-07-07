@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card">

        <div class="card-header">
            <h3>View Task</h3>
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th width="200">Assigned User</th>
                    <td>{{ $task->user->name }}</td>
                </tr>

                <tr>
                    <th>Task Title</th>
                    <td>{{ $task->title }}</td>
                </tr>

                <tr>
                    <th>Description</th>
                    <td>{{ $task->description }}</td>
                </tr>

                <tr>
                    <th>Priority</th>
                    <td>{{ $task->priority }}</td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>{{ $task->status }}</td>
                </tr>

                <tr>
                    <th>Due Date</th>
                    <td>{{ $task->due_date }}</td>
                </tr>

                <tr>
                    <th>Created At</th>
                    <td>{{ $task->created_at->format('d-m-Y') }}</td>
                </tr>

            </table>

            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                Back
            </a>

            <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-warning">
                Edit
            </a>

        </div>

    </div>

</div>

@endsection