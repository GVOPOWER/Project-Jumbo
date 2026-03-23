<?php

/**
 * AppServiceProvider.php - Hoofd service provider van de applicatie
 *
 * @author  Gio, Abdul
 * @date    2025-01-26
 */

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

/**
 * Service provider klasse voor het registreren en bootstrappen van applicatie-services
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Registreer applicatie-services in de container
     *
     * @return void
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap applicatie-services na registratie
     *
     * @return void
     */
    public function boot(): void
    {
        //
    }
}
