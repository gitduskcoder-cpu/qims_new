<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WorkTypeSeeder extends Seeder
{
    public function run()
    {
        DB::table('work_types')->insert([
            [
                'label' => 'Own Worker',
                'value' => 'own_worker',
            ],
            [
                'label' => 'Supply Worker',
                'value' => 'supply_worker',
            ],
        ]);
    }
}

