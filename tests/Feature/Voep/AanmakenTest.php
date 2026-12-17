<?php

/**
 * @author Codex (lokale VOEP-oefening)
 * @date 2026-12-17
 */

namespace Tests\Feature\Voep;

final class AanmakenTest extends ProductTestCase
{
    private const URL = '/employee/products';

    /** A01. Opslaan levert precies één nieuw product en een bevestiging op. */
    public function testA01GeldigProduct(): void
    {
        $this->get(self::URL.'/create')->assertOk()->assertSeeText('Product aanmaken');
        $this->post(self::URL, $this->form())
            ->assertRedirect(self::URL)->assertSessionHas('success', 'Product toegevoegd');
        $this->assertDatabaseCount('products', 1);
        $this->assertDatabaseHas('products', $this->form());
    }

    /** A02. Bij een ontbrekende naam blijft de tabel leeg. */
    public function testA02ZonderNaam(): void
    {
        $this->from(self::URL.'/create')->post(self::URL, $this->form(['name' => '']))
            ->assertRedirect(self::URL.'/create')->assertSessionHasErrors('name');
        $this->assertDatabaseCount('products', 0);
    }

    /** A03. Nul ligt net onder de ondergrens van één cent. */
    public function testA03PrijsNul(): void
    {
        $this->from(self::URL.'/create')->post(self::URL, $this->form(['price' => '0.00']))
            ->assertRedirect(self::URL.'/create')->assertSessionHasErrors('price');
        $this->assertDatabaseCount('products', 0);
    }

    /** A04. Een klant mag ook met een geldig formulier niets toevoegen. */
    public function testA04KlantKanNietToevoegen(): void
    {
        $this->asCustomer();
        $this->post(self::URL, $this->form())->assertRedirect('/')
            ->assertSessionHas('error', 'Je hebt geen toegang tot het beheerportaal.');
        $this->assertDatabaseCount('products', 0);
    }
}
