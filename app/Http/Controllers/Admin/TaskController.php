<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\User;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::with('user')->latest()->get();

        return view('admin.task.index', compact('tasks'));

//         return view('admin.task.index',[
//     'tasks'=>$tasks
// ]);  

    }

    public function create()
    {
        $users = User::where('role', 'user')->get();

        return view('admin.task.create', ['users'=>$users]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'title' => 'required',
            'priority' => 'required',
            'status' => 'required',
            'due_date' => 'required|date'
        ]);

        Task::create($request->all());

        return redirect()->route('tasks.index')
            ->with('success', 'Task Created Successfully');
    }

    public function show(Task $task)
    {
        return view('admin.task.show', compact('task'));
    }

    public function edit(Task $task)
    {
        $users = User::where('role', 'user')->get();

        return view('admin.task.edit', compact('task', 'users'));
    }

    public function update(Request $request, Task $task)
    {
        $request->validate([
            'user_id' => 'required',
            'title' => 'required',
            'priority' => 'required',
            'status' => 'required',
            'due_date' => 'required|date'
        ]);

        $task->update($request->all());

        return redirect()->route('tasks.index')
            ->with('success', 'Task Updated Successfully');
    }



    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Task Deleted Successfully');
    }
}