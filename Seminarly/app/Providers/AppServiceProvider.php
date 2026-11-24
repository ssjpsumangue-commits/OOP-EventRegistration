<?php

namespace App\Providers;

use App\Contracts\QRCodeGeneratorInterface;
use App\Services\TicketMarkGenerator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(QRCodeGeneratorInterface::class, TicketMarkGenerator::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
