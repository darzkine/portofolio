<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // PHP 8.6 memberi peringatan saat kelas sesi bawaan Laravel dimuat, dan Laravel mengubahnya
        // jadi exception (halaman error ikut memuat sesi lewat Redirector). Muat kelasnya dengan @
        // supaya peringatan itu diabaikan. Aman dihapus bila memakai versi PHP yang didukung Laravel.
        @class_exists(\Illuminate\Session\ArraySessionHandler::class);
        @class_exists(\Illuminate\Session\DatabaseSessionHandler::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Dipakai navbar dan footer, termasuk di halaman error yang tanpa controller.
        View::composer(['layouts.*', 'errors.*'], function ($view) {
            if (array_key_exists('owner', $view->getData())) {
                return;
            }
            $owner = config('portfolio.owner');
            $hasCv = file_exists(public_path($owner['cv']));
            $view->with('owner', $owner + ['has_cv' => $hasCv, 'cv_url' => $hasCv ? asset($owner['cv']) : null]);
        });
    }
}
