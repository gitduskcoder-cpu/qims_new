<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Module;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run()
    {

        $actions = ['view','add','edit','delete'];

        $modules = Module::whereNotNull('route')->get();

        foreach($modules as $module){

            foreach($actions as $action){

                Permission::firstOrCreate([
                    'name'=>$module->slug.'.'.$action,
                    'guard_name'=>'employee'
                ]);

            }

        }

    }
}