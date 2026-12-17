<?php

/**
 * @author Codex (lokale VOEP-oefening)
 * @date 2026-12-17
 */

namespace Tests\Feature\Voep;

final class BekijkenTest extends ProductTestCase
{
    private const URL = '/employee/products';

    /** B01. Vergelijk de inhoud van de rij met het opgeslagen product. */
    public function testB01GegevensInOverzicht(): void
    {
        $product = $this->product();
        $this->get(self::URL)->assertOk()
            ->assertSeeTextInOrder(['Testbol', 'Brood', '€2,49', 'Beschikbaar'])
            ->assertSee(self::URL.'/'.$product->id.'/edit');
    }

    /** B02. Zonder productgegevens verschijnt een begrijpelijke lege toestand. */
    public function testB02LeegOverzicht(): void
    {
        $this->get(self::URL)->assertOk()->assertSeeText('Geen producten gevonden')
            ->assertDontSeeText('Bewerken');
    }

    /** B03. Het bewerkscherm leest geen ander product bij een onbekend nummer. */
    public function testB03OnbekendProduct(): void
    {
        $this->product();
        $this->get(self::URL.'/99999/edit')->assertNotFound()->assertDontSeeText('Testbol');
        $this->assertDatabaseCount('products', 1);
    }

    /** B04. Een ingelogde klant krijgt het beheeroverzicht niet te zien. */
    public function testB04KlantKanBeheerNietOpenen(): void
    {
        $this->product();
        $this->asCustomer();
        $this->get(self::URL)->assertRedirect('/')
            ->assertSessionHas('error', 'Je hebt geen toegang tot het beheerportaal.')
            ->assertDontSeeText('Bewerken');
    }
}
