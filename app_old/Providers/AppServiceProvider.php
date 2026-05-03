<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Module;
use App\Models\Userpermission;
//use App\Illuminte\Support\Facades\Auth;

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
    $menus = Module::where('is_submodule', 0)->orderBy('issort')->get();
    View::share('menus', $menus);
    //$auth=Auth::user()->id;
    // $permission= Userpermission::where('user_id',auth()->user()->id)->get();
    // View::share('modulesWithPermission', $modulesWithviewPermission);
}

}
