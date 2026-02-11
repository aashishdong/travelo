<?php

namespace App\Providers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Tour;
use Illuminate\Support\ServiceProvider;

class WebsiteServiceProvider extends ServiceProvider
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
    public function boot()
    {
        view()->composer('website.*', function ($view) {
            $tourlist = Tour::where('status',1)->where('highlight', 1)->get();

            
            $blog = Blog::where('show_on_menu', 1)->where('status', 1)->take(4)->get();
            $destination = Destination::where('status', 1)->take(4)->get();
            
            // $category = Category::get();
        //    dd()
    
            // $sdasdsad = Blog::get();

            $view->with([
                'tours' => $tourlist,
                'blogs' => $blog,
                'destinations'=>$destination,
                // 'category' => $category,
            ]);
        });
    }
}
