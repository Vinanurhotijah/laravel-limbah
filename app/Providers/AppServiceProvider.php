<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Carbon\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Limbah;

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
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $limbahTerlambat = Limbah::whereNull('tgl_pengangkutan')
                ->whereDate('tgl_pengemasan', '<', Carbon::now()->subDays(5))
                ->count();
                
                $view->with('notifikasiTerlambat', $limbahTerlambat);
            } else {
                $view->with('notifikasiTerlambat', 0);
            }
        });
    }

}
