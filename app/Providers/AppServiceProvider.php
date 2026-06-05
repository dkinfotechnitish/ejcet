<?php

namespace App\Providers;

use App\Models\DocAnnounancement;
use Illuminate\Support\Facades\View;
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
    public function boot()
    {

        // View::composer('*', function ($view) {
        //     $announancement = DocAnnounancement::where('status', 'active')
        //         ->get()
        //         ->makeHidden(['syllabus_docs', 'info_bulltin_docs']);

        //     $view->with('announancement', $announancement);
        // });
    }
}
