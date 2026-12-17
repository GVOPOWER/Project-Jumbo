<?php

namespace Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use LogicException;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    /** Weiger elke echte database voordat Laravel de migraties uitvoert. */
    protected function beforeRefreshingDatabase(): void
    {
        if (!$this->app->environment('testing')
            || config('database.default') !== 'sqlite'
            || config('database.connections.sqlite.driver') !== 'sqlite'
            || config('database.connections.sqlite.database') !== ':memory:'
            || config('database.connections.sqlite.url'))
        {
            throw new LogicException('Gebruik voor VOEP uitsluitend SQLite in het geheugen in de testomgeving.');
        }
    }

    /** Genereer alleen voor deze test een sleutel. Een .env-bestand is niet nodig. */
    protected function setUp(): void
    {
        parent::setUp();
        config(['app.key' => 'base64:'.base64_encode(random_bytes(32))]);
    }
}
