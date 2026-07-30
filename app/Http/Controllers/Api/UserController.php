<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    
    public function index(){
    return User::all();
   }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $validated = $request->validate([
        '*.name' => 'required|string|max:255',
        '*.email' => 'required|email|unique:users,email',
        '*.password' => 'required|string|min:8',
        '*.phone' => 'nullable|string|max:20',
        '*.city' => 'nullable|string|max:255',
    ]);

    $users = [];

    foreach ($validated as $user) {
        $user['password'] = Hash::make($user['password']);
        $users[] = User::create($user);
    }

    return response()->json([
        'message' => 'Users created successfully',
        'data' => $users
    ], 201);
}

    /**
     * Display the specified resource.
     */
   
    public function show(string $id){
    $user = User::findOrFail($id);

    return response()->json($user);
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id){
    $user = User::findOrFail($id);

    $validated = $request->validate([
        'name' => 'sometimes|required|string|max:255',
        'email' => 'sometimes|required|email|unique:users,email,' . $id,
        'password' => 'nullable|string|min:8',
        'phone' => 'nullable|string|max:15',
        'city' => 'nullable|string|max:255',
    ]);

    if ($request->filled('password')) {

    $validated['password'] = Hash::make($validated['password']);

   }

    $user->update($validated);

    return response()->json([
        'message' => 'User updated successfully',
        'data' => $user
    ]);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id){
    $user = User::findOrFail($id);

    $user->delete();

    return response()->json([
        'message' => 'User deleted successfully'
    ]);
}
}
