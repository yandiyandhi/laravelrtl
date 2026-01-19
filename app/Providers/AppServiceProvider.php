<?php

namespace App\Providers;

use App\Models\Rak;
use App\Models\Level;
use App\Models\Product;
use App\Models\Category;
use App\Models\Kuantitas;
use App\Observers\RakObserver;
use App\Observers\LevelObserver;
use App\Observers\ProductObserver;
use App\Observers\CategoryObserver;
use App\Observers\KuantitasObserver;
use Illuminate\Support\ServiceProvider;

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
        Category::observe(CategoryObserver::class);
        Product::observe(ProductObserver::class);
        Kuantitas::observe(KuantitasObserver::class);
        Level::observe(LevelObserver::class);
        Rak::observe(RakObserver::class);
    }
}