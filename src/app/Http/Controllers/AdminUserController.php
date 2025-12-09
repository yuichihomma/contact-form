<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\AdminUserRequest;


class AdminUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(AdminUserRequest $request)
    {
        User::create([
            'name' =>$request->name,
            'email' =>$request->email,
            'password' =>Hash::make($request->password),
        ]);

        auth()->attempt($request->only('email', 'password'));

        return redirect()->route('admin.index');
    }
}

