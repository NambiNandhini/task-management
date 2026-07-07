@extends('layouts.app')

@section('content')

<div class="container">

    <h3>My Tasks</h3>

    <table class="table table-bordered">

        <thead>
            <tr>
                <th>Title</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Due Date</th>
            </tr>
        </thead>

        <tbody>

            @forelse($tasks as $task)

                <tr>
                    <td>{{ $task->title }}</td>
                    <td>{{ $task->priority }}</td>
                    <td>{{ $task->status }}</td>
                    <td>{{ $task->due_date }}</td>
                </tr>

            @empty

                <tr>
                    <td colspan="4" class="text-center">
                        No tasks assigned.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection