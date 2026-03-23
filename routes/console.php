<?php

/**
 * Console Routes - Artisan commando's voor de Jumbo Bakkerij applicatie.
 *
 * @author Gio, Abdul
 * @date 2025-01-26
 */

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

// ============================================================
// Artisan Commando's
// ============================================================

Artisan::command('inspire', function ()
{
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
