@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card">
        <div class="card-header">
            <h3>Add Task</h3>
        </div>

        <div class="card-body">

            <form action="{{ route('tasks.store') }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Assign User</label>

                    <select name="user_id" class="form-control">

                        <option value="">Select User</option>

                        @foreach($users as $user)

                            <option value="{{ $user->id }}">
                                {{ $user->name }}
                            </option>

                        @endforeach

                    </select>

                    @error('user_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                </div>

                <div class="mb-3">

                    <label class="form-label">Task Title</label>

                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ old('title') }}">

                    @error('title')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                </div>

                <div class="mb-3">

                    <label class="form-label">Description</label>

                    <textarea name="description"
                              class="form-control"
                              rows="4">{{ old('description') }}</textarea>

                </div>

                <div class="mb-3">

                    <label class="form-label">Priority</label>

                    <select name="priority" class="form-control">

                        <option value="">Select Priority</option>

                        <option value="Low">Low</option>

                        <option value="Medium">Medium</option>

                        <option value="High">High</option>

                    </select>

                    @error('priority')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                </div>

                <div class="mb-3">

                    <label class="form-label">Status</label>

                    <select name="status" class="form-control">

                        <option value="">Select Status</option>

                        <option value="Pending">Pending</option>

                        <option value="In Progress">In Progress</option>

                        <option value="Completed">Completed</option>

                    </select>

                    @error('status')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                </div>

                <div class="mb-3">

                    <label class="form-label">Due Date</label>

                    <input type="date"
                           name="due_date"
                           class="form-control"
                           value="{{ old('due_date') }}">

                    @error('due_date')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                </div>

                <button type="submit" class="btn btn-success">
                    Save
                </button>

                <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>

    </div>

</div>

@endsection