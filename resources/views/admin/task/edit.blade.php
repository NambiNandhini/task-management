@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card">

        <div class="card-header">
            <h3>Edit Task</h3>
        </div>

        <div class="card-body">

            <form action="{{ route('tasks.update',$task->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label class="form-label">Assign User</label>

                    <select name="user_id" class="form-control">

                        @foreach($users as $user)

                            <option value="{{ $user->id }}"
                                {{ $task->user_id == $user->id ? 'selected' : '' }}>

                                {{ $user->name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">Task Title</label>

                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ $task->title }}">

                </div>

                <div class="mb-3">

                    <label class="form-label">Description</label>

                    <textarea name="description"
                              class="form-control"
                              rows="4">{{ $task->description }}</textarea>

                </div>

                <div class="mb-3">

                    <label class="form-label">Priority</label>

                    <select name="priority" class="form-control">

                        <option value="Low"
                            {{ $task->priority == 'Low' ? 'selected' : '' }}>
                            Low
                        </option>

                        <option value="Medium"
                            {{ $task->priority == 'Medium' ? 'selected' : '' }}>
                            Medium
                        </option>

                        <option value="High"
                            {{ $task->priority == 'High' ? 'selected' : '' }}>
                            High
                        </option>

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">Status</label>

                    <select name="status" class="form-control">

                        <option value="Pending"
                            {{ $task->status == 'Pending' ? 'selected' : '' }}>
                            Pending
                        </option>

                        <option value="In Progress"
                            {{ $task->status == 'In Progress' ? 'selected' : '' }}>
                            In Progress
                        </option>

                        <option value="Completed"
                            {{ $task->status == 'Completed' ? 'selected' : '' }}>
                            Completed
                        </option>

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">Due Date</label>

                    <input type="date"
                           name="due_date"
                           class="form-control"
                           value="{{ $task->due_date }}">

                </div>

                <button type="submit" class="btn btn-primary">
                    Update
                </button>

                <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>

    </div>

</div>

@endsection