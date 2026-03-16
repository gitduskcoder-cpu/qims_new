<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {

        $admin = Role::where('name','Admin')->first();
        $manager = Role::where('name','Manager')->first();
        $employee = Role::where('name','Employee')->first();

        $admin->syncPermissions(Permission::all());

        $manager->syncPermissions(
            Permission::where('name','like','%.view')
            ->orWhere('name','like','%.edit')
            ->get()
        );

        $employee->syncPermissions(
            Permission::where('name','like','%.view')->get()
        );

    }
}
