<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;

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
    public function store(StoreUserRequest $request){

       $validated = $request->validated();

    foreach ($validated as &$user) {
        $user['password'] = Hash::make($user['password']);
        $user['created_at'] = now(); 
        $user['updated_at'] = now();
    }

    User::insert($validated);

    return response()->json([
        'message' => 'Users created successfully',
        'data' =>$user 
    ], 201);

    // $validated = $request->validate([
    //     '*.name' => 'required|string|max:255',
    //     '*.email' => 'required|email|unique:users,email',
    //     '*.password' => 'required|string|min:8',
    //     '*.phone' => 'nullable|string|max:20',
    //     '*.city' => 'nullable|string|max:255',
    // ]);

    // $users = [];

    // foreach ($validated as $user) {
    //     $user['password'] = Hash::make($user['password']);
    //     $users[] = User::create($user);
    // }

    // return response()->json([
    //     'message' => 'Users created successfully',
    //     'data' => $users
    // ], 201);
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
    public function update(UpdateUserRequest $request, string $id){
         $user = User::findOrFail($id);

        $validated = $request->validated();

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
