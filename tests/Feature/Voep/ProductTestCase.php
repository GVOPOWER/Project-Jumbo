<?php

/**
 * @author Codex (lokale VOEP-oefening)
 * @date 2026-12-17
 */

namespace Tests\Feature\Voep;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use LogicException;
use Tests\TestCase;

abstract class ProductTestCase extends TestCase
{
    use RefreshDatabase;

    protected Category $category;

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

    /** Elke test begint met één categorie, een tijdelijke sleutel en een medewerker. */
    protected function setUp(): void
    {
        parent::setUp();
        config(['app.key' => 'base64:'.base64_encode(random_bytes(32))]);
        $this->category = Category::create(['name' => 'Brood']);
        $this->actingAs(User::factory()->create(['role' => 'employee']));
    }

    /** Hetzelfde geldige formulier voor alle scenario’s, met gerichte afwijkingen. */
    protected function form(array $changes = []): array
    {
        return array_replace([
            'name' => 'Testbol',
            'price' => '2.49',
            'category_id' => $this->category->id,
            'available' => '1',
        ], $changes);
    }

    /** Bouw de uitgangssituatie los van de te testen controller op. */
    protected function product(string $name = 'Testbol'): Product
    {
        return Product::create([
            'name' => $name,
            'price' => '2.49',
            'category_id' => $this->category->id,
        ])->refresh();
    }

    /** Wissel naar de gewone klantrol zonder het rechtenfilter uit te schakelen. */
    protected function asCustomer(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'customer']));
    }
}
