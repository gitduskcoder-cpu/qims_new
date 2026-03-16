<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Module;

class ModuleSeeder extends Seeder
{
    public function run()
    {

        $modules = [

            /*
            |--------------------------------------------------------------------------
            | MAIN MENU
            |--------------------------------------------------------------------------
            */

            [
                'name' => 'MAIN MENU',
                'slug' => 'main_menu',
                'children' => [

                    [
                        'name' => 'Dashboard',
                        'slug' => 'dashboard',
                        'icon' => 'ti ti-smart-home',
                        'route' => 'dashboard'
                    ]

                ]
            ],

            /*
            |--------------------------------------------------------------------------
            | CRM
            |--------------------------------------------------------------------------
            */

            [
                'name' => 'CRM',
                'slug' => 'crm',
                'children' => [

                    [
                        'name' => 'Contacts',
                        'slug' => 'contacts',
                        'icon' => 'ti ti-user-shield',
                        'route' => 'contacts'
                    ],

                    [
                        'name' => 'Companies',
                        'slug' => 'companies',
                        'icon' => 'ti ti-building',
                        'route' => 'companies'
                    ]

                ]
            ],

            /*
            |--------------------------------------------------------------------------
            | DWM
            |--------------------------------------------------------------------------
            */

            [
                'name' => 'DWM',
                'slug' => 'dwm',
                'children' => [

                    [
                        'name' => 'Daily Work Management',
                        'slug' => 'daily_work_management',
                        'icon' => 'ti ti-box',
                        'children' => [

                            [
                                'name' => 'Rep Activity',
                                'slug' => 'rep_activity',
                                'route' => 'rep-activity'
                            ],

                            [
                                'name' => 'DWM Task Creation',
                                'slug' => 'dwm_task_creation',
                                'route' => 'task-activity.index'
                            ],

                            [
                                'name' => 'DWM Admin View',
                                'slug' => 'dwm_admin_view',
                                'route' => 'view-activity'
                            ]

                        ]
                    ]

                ]
            ],

            /*
            |--------------------------------------------------------------------------
            | PROJECTS
            |--------------------------------------------------------------------------
            */

            [
                'name' => 'PROJECTS',
                'slug' => 'projects',
                'children' => [

                    [
                        'name' => 'Clients',
                        'slug' => 'clients',
                        'icon' => 'ti ti-users-group',
                        'route' => 'clients.index'
                    ],

                    [
                        'name' => 'Yard',
                        'slug' => 'yards',
                        'icon' => 'ti ti-users-group',
                        'route' => 'yards.index'
                    ],

                    [
                        'name' => 'Task Management',
                        'slug' => 'task_management',
                        'icon' => 'ti ti-box',
                        'children' => [

                            [
                                'name' => 'Task Entry',
                                'slug' => 'task_entry',
                                'route' => 'task.index'
                            ],

                            [
                                'name' => 'Task History',
                                'slug' => 'task_history',
                                'route' => 'task.history'
                            ]

                        ]
                    ],

                    [
                        'name' => 'Projects',
                        'slug' => 'projects_list',
                        'icon' => 'ti ti-box',
                        'children' => [

                            [
                                'name' => 'Marine Projects',
                                'slug' => 'marine_projects',
                                'route' => 'projects.index'
                            ],

                            [
                                'name' => 'Supply Worker Projects',
                                'slug' => 'supply_worker_projects',
                                'route' => 'supply.projects.index'
                            ],

                            [
                                'name' => 'SWP Attendance Report',
                                'slug' => 'swp_attendance_report',
                                'route' => 'swp.attendance.report'
                            ]

                        ]
                    ]

                ]
            ],

            /*
            |--------------------------------------------------------------------------
            | HRM
            |--------------------------------------------------------------------------
            */

            [
                'name' => 'HRM',
                'slug' => 'hrm',
                'children' => [

                    [
                        'name' => 'Employees',
                        'slug' => 'employees',
                        'icon' => 'ti ti-users',
                        'children' => [

                            [
                                'name' => 'Employee Lists',
                                'slug' => 'employee_lists',
                                'route' => 'employee'
                            ]

                        ]
                    ],

                    [
                        'name' => 'Holidays',
                        'slug' => 'holidays',
                        'icon' => 'ti ti-calendar-event',
                        'route' => 'holidays.index'
                    ],

                    [
                        'name' => 'Attendance',
                        'slug' => 'attendance',
                        'icon' => 'ti ti-users',
                        'children' => [

                            [
                                'name' => 'Shift Master',
                                'slug' => 'shift_master',
                                'route' => 'shifts.index'
                            ],

                            [
                                'name' => 'Shift Allocation',
                                'slug' => 'shift_allocation',
                                'route' => 'shift_allocation.index'
                            ],

                            [
                                'name' => 'Attendance Entry',
                                'slug' => 'attendance_entry',
                                'route' => 'attendance.index'
                            ],

                            [
                                'name' => 'Production Entry',
                                'slug' => 'production_entry',
                                'route' => 'production.index'
                            ]

                        ]
                    ]

                ]
            ],

            /*
            |--------------------------------------------------------------------------
            | SETTINGS
            |--------------------------------------------------------------------------
            */

            [
                'name' => 'SETTINGS',
                'slug' => 'settings',
                'children' => [

                    [
                        'name' => 'Masters',
                        'slug' => 'masters',
                        'icon' => 'ti ti-database',
                        'children' => [

                            [
                                'name' => 'Users',
                                'slug' => 'users',
                                'route' => 'users.index'
                            ],

                            [
                                'name' => 'Modules',
                                'slug' => 'modules',
                                'route' => 'module.index'
                            ],

                            [
                                'name' => 'Permissions',
                                'slug' => 'permissions',
                                'route' => 'permissions.index'
                            ],

                            [
                                'name' => 'Company',
                                'slug' => 'company',
                                'route' => 'mcompanies'
                            ]

                        ]
                    ]

                ]
            ]

        ];

        $this->createModules($modules);
    }

    private function createModules($modules, $parentId = null)
    {
        foreach ($modules as $module) {

            $newModule = Module::updateOrCreate(
                ['slug' => $module['slug']],
                [
                    'name'      => $module['name'],
                    'route'     => $module['route'] ?? null,
                    'icon'      => $module['icon'] ?? null,
                    'parent_id' => $parentId
                ]
            );

            if (isset($module['children'])) {
                $this->createModules($module['children'], $newModule->id);
            }
        }
    }
}