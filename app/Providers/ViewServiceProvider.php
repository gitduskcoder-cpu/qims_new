<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Module;

class ViewServiceProvider extends ServiceProvider
{

    public function register()
    {
        //
    }

    public function boot()
    {

        View::composer('*', function ($view) {

            $modules = Module::whereNull('parent_id')
                ->with('children')
                ->orderBy('sort_order')
                ->get();

            $view->with('sidebarModules', $modules);

        });

    }
}