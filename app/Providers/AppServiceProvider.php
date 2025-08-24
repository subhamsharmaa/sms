<?php

namespace App\Providers;

use Spatie\Permission\PermissionRegistrar;
use Illuminate\Support\ServiceProvider;
use App\Models\Permission;
use App\Models\Role;
use Filament\Schemas\Components\Section;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        app(PermissionRegistrar::class)
            ->setPermissionClass(Permission::class)
            ->setRoleClass(Role::class);

        //

        Gate::before(function(){
            return env('IGNORE_AUTHORIZATION',false);
        });

        Section::configureUsing(function(Section $section){
            return $section->columnSpanFull();
        });
    }
}
