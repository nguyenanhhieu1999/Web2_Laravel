<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Banner;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        /**
         * HEADER FRONTEND
         */
        View::composer('layouts.frontend.partials.header', function ($view) {
            $categories = Category::where('status', 1)->get();
            $brands = Brand::where('status', 1)->get();

            $view->with(compact('categories', 'brands'));
        });

        /**
         * BANNER GLOBAL FRONTEND (FIX CHUẨN)
         */
        $banners = Banner::where('status', 1)
            ->orderBy('position', 'asc')
            ->get();

        View::share('banners', $banners);
    }
}