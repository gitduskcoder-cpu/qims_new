<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Models\Module;

class PermissionController extends Controller
{

    public function index()
    {
        $roles = Role::with('permissions')->get();

        $modules = Module::whereNotNull('route')
            ->orderBy('parent_id')
            ->orderBy('name')
            ->get();

        return view('permission.index', compact('roles','modules'));
    }


    // public function store(Request $request)
    // {

    //     $role = Role::create([
    //         'name' => $request->role
    //     ]);

    //     if($request->permissions){
    //         $role->syncPermissions($request->permissions);
    //     }

    //     return response()->json([
    //         'status' => true,
    //         'message' => 'Permission Added Successfully'
    //     ]);
    // }

    public function store(Request $request)
    {
        $exists = Role::where('name', $request->role)->exists();

        if ($exists) {
            return response()->json([
                'status' => false,
                'message' => 'Role already exists'
            ]);
        }

        $role = Role::create([
            'name' => $request->role
        ]);

        if ($request->permissions) {
            $role->syncPermissions($request->permissions);
        }

        return response()->json([
            'status' => true,
            'message' => 'Permission Added Successfully'
        ]);
    }


    public function edit($id)
    {
        $role = Role::with('permissions')->findOrFail($id);

        return response()->json([
            'data' => $role,
            'permissions' => $role->permissions->pluck('name')->toArray()
        ]);
    }


    public function update(Request $request, $id)
    {

        $role = Role::findOrFail($id);

        $role->update([
            'name' => $request->role
        ]);

        $role->syncPermissions($request->permissions);

        return response()->json([
            'status' => true,
            'message' => 'Permission Updated Successfully'
        ]);
    }

}