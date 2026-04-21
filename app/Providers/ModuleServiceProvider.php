<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class ModuleServiceProvider extends ServiceProvider
{
    public function register()
    {
        $modules = config('modules.modules');
        
        foreach ($modules as $module) {
            $this->loadViewsFrom(base_path("Modules/{$module}/Views"), strtolower($module));
            $this->loadRoutesFrom(base_path("Modules/{$module}/Routes/web.php"));
            $this->loadMigrationsFrom(base_path("Modules/{$module}/Database/Migrations"));
        }
    }

    public function boot()
    {
        //
    }
}
