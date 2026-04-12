<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('users.index')->with('users', $users);
    }

    public function create()
    {
        $roles = Role::pluck('name', 'id');
        $defaultRole = Role::where('name', 'Participant')->value('id');
        return view('users.create')->with(['roles' => $roles, 'defaultRole' => $defaultRole]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'middlename' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users',
            'mobile_no' => 'nullable|string|max:20',
            'password' => 'required|string|min:8',
            'is_active' => 'boolean',
            'role' => 'required|exists:roles,name',
        ]);

        $user = User::create([
            'firstname' => $request->firstname,
            'middlename' => $request->middlename,
            'lastname' => $request->lastname,
            'email' => $request->email,
            'mobile_no' => $request->mobile_no,
            'password' => Hash::make($request->password),
            'is_active' => $request->has('is_active'),
            'email_verified_at' => now(),
        ]);

        $user->assignRole($request->role);

        return redirect()->route('users.index')->with('success', 'User created successfully!');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $roles = Role::pluck('name', 'id');
        $defaultRole = Role::where('name', 'Participant')->value('id');
        return view('users.edit')->with(['user' => $user, 'roles' => $roles, 'defaultRole' => $defaultRole]);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->update($request->all());
        $role = Role::find($request->role);
        $user->syncRoles($role->name);
        return redirect()->route('users.index')->with('success', 'User updated successfully!');
    }

    public function delete($id)
    {
        // Code to delete user
    }
}
