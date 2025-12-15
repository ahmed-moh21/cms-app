<?php

namespace App\Http\Controllers;

use App\Mail\UserCreated;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class UserController extends Controller
{
    public function addUser()
    {
        return view('admin.adduser');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class]
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        $plainPassword = $request->password;
        Mail::to($user->email)->send(new UserCreated($user->name, $user->email, $plainPassword));
        return redirect(route('dashboard', absolute: false));
    }

    public function create()
    {
        return view('admin.createpost');
    }

    public function getUsers()
    {
        $users = User::where('status', 'user')->get();
        return view('admin.users', compact('users'));
    }

    public function deleteUsers($id)
    {
        User::findorFail($id)->delete();

        return redirect(route('dashboard', absolute: false));
    }
}
