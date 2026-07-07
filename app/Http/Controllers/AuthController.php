<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Task;

class AuthController extends Controller
{


   public function register()
    {
        return view('auth.register');
    }

public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6',
        'role' => 'required'
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => $request->role,
    ]);

    return redirect('/login')->with('success','Registration Successful');
}

     public function login()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {

        if (Auth::user()->role == 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('user.dashboard');
    }

    return back()->with('error', 'Invalid Email or Password');
}
    
     public function dashboard()
    {
        if(!Auth::check())
        {
            return redirect('/login');
        }

        return view('dashboard');
    }

    public function logout()
    {
        Auth::logout();

        return redirect('/login');
    }

public function adminDashboard()
{
    $totalUsers = User::where('role', 'user')->count();

    $totalTasks = Task::count();

    $pendingTasks = Task::where('status', 'Pending')->count();

    $completedTasks = Task::where('status', 'Completed')->count();

    $tasks = Task::with('user')->latest()->get();

    return view('admin.dashboard', compact(
        'totalUsers',
        'totalTasks',
        'pendingTasks',
        'completedTasks',
        'tasks'
    ));
}
public function userDashboard()
{
    if(!Auth::check())
    {
        return redirect('/login');
    }

    return view('user.dashboard');
}


}
