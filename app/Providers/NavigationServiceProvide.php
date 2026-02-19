<?php

namespace App\Providers;

use App\Models\NavigationMenu;
use App\Models\NavigationMenus;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cache;
class NavigationServiceProvide extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
   public function boot(): void
   {
    // View::composer('*', function ($view) {
    //     $view->with('flightMenus',
    //         NavigationMenu::where('parent_id', 2)
    //             ->where('is_active', 1)
    //             ->get()
    //     );
    // });
    
}
}
