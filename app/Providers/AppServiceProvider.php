<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Carbon::setLocale('id');
        Paginator::defaultView('partials.pagination');

        Blade::directive('rupiah', fn ($e) => "<?php echo 'Rp '.number_format((float) ($e), 0, ',', '.'); ?>");

        View::composer('layouts.app', function ($view) {
            if ($u = auth()->user()) {
                $view->with('unreadAlerts', $u->financialAlerts()->whereNull('read_at')->latest()->take(6)->get());
                $view->with('unreadCount', $u->financialAlerts()->whereNull('read_at')->count());
            }
        });
    }
}
