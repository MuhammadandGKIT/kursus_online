<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Cek role helper
    private function checkAdmin(Request $request)
    {
        $user = $request->user();
        if (!$user || $user->role !== 'ADMIN') {
            abort(403, 'Forbidden, only admin can access');
        }
    }

    public function index(Request $request)
    {
        $this->checkAdmin($request);
        return User::all();
    }

    public function store(Request $request)
    {
        $this->checkAdmin($request);

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:USER,ADMIN',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return response()->json($user, 201);
    }

    public function show(Request $request, User $user)
    {
        $this->checkAdmin($request);
        return $user;
    }

    public function update(Request $request, User $user)
    {
        $this->checkAdmin($request);

        $request->validate([
            'name'  => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'role'  => 'sometimes|in:USER,ADMIN',
        ]);

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->update($request->only(['name', 'email', 'role']));

        return response()->json($user);
    }

    public function destroy(Request $request, User $user)
    {
        $this->checkAdmin($request);

        $user->delete();
        return response()->json(['message' => 'User deleted']);
    }
}
