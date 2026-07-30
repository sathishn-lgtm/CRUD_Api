<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;

class AdminController extends Controller
{
    public function index(){
    return Admin::all();
   }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request){
   $validated = $request->validate([
    'name' => 'required|string|max:255',
    'email' => 'required|email|unique:admins,email',
    'department' => 'nullable|string|max:255',
]);

$admin = Admin::create($validated);

return response()->json([
    'message' => 'Admin created successfully',
    'data' => $admin
], 201);
}

    /**
     * Display the specified resource.
     */
   
    public function show(string $id){
    $admin = Admin::findOrFail($id);

    return response()->json($admin);
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id){
    $admin = Admin::findOrFail($id);

    $validated = $request->validate([
        'name' => 'sometimes|required|string|max:255',
        'email' => 'sometimes|required|email|unique:admins,email,' . $id,
        'department' => 'nullable|string|max:255',
        
    ]);

    $admin->update($validated);

    return response()->json([
        'message' => 'Admin updated successfully',
        'data' => $admin
    ]);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id){
    $admin = Admin::findOrFail($id);

    $admin->delete();

    return response()->json([
        'message' => 'Admin deleted successfully'
    ]);
}
}
