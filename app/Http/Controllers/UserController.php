<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Module;
use Spatie\Permission\Models\Role;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{

    public function index()
    {
        $users = Employee::get();

        $modules = Module::select('name', 'slug', 'route')
            ->whereNotNull('route')
            ->orderBy('sort_order')
            ->get();

        $roles = Role::pluck('name');

        return view('users.index', compact('users', 'modules', 'roles'));
    }


    public function edit($id)
    {
        $user = Employee::findOrFail($id);

        $storedPermissions = json_decode($user->permissioncheck, true) ?? [
            'add' => [],
            'remove' => []
        ];

        $rolePermissions = [];

        if ($user->user_role) {
            $role = Role::where('name', $user->user_role)
                ->with('permissions')
                ->first();

            if ($role) {
                $rolePermissions = $role->permissions->pluck('name')->toArray();
            }
        }

        return response()->json([
            'status' => true,
            'data' => $user,
            'role_permissions' => $rolePermissions,
            'user_add_permissions' => $storedPermissions['add'] ?? [],
            'user_remove_permissions' => $storedPermissions['remove'] ?? []
        ]);
    }


    public function update(Request $request, $id)
    {
        try {

            $validated = $request->validate([
                'name'        => 'required|string|max:255',
                'email'       => 'required|email|unique:employees,email,' . $id,
                'role'        => 'required',
                'permissions' => 'nullable|array'
            ]);

            $user = Employee::findOrFail($id);

            // 🔥 GET ROLE PERMISSIONS
            $rolePermissions = [];

            if ($request->role) {
                $role = Role::where('name', $request->role)
                    ->with('permissions')
                    ->first();

                if ($role) {
                    $rolePermissions = $role->permissions->pluck('name')->toArray();
                }
            }

            $selectedPermissions = $request->permissions ?? [];

            // ❌ Removed from role
            $removedPermissions = array_diff($rolePermissions, $selectedPermissions);

            // ➕ Added by user
            $addedPermissions = array_diff($selectedPermissions, $rolePermissions);

            // SAVE
            $user->username  = $request->name;
            $user->email     = $request->email;
            $user->phone     = $request->mobileno;
            $user->user_role = $request->role;

            $user->permissioncheck = json_encode([
                'add'    => array_values($addedPermissions),
                'remove' => array_values($removedPermissions)
            ]);

            $user->save();

            return response()->json([
                'status'  => true,
                'message' => 'User updated successfully'
            ]);

        } catch (ValidationException $e) {

            return response()->json([
                'status' => false,
                'errors' => $e->errors()
            ], 422);
        }
    }


    public function getRolePermissions($role)
    {
        $role = Role::where('name', $role)
            ->with('permissions')
            ->first();

        if (!$role) {
            return response()->json([]);
        }

        return response()->json(
            $role->permissions->pluck('name')
        );
    }
}