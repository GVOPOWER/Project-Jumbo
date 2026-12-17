<?php

/**
 * @author Codex (lokale VOEP-oefening)
 * @date 2026-12-17
 */

namespace Tests\Feature\Voep;

final class VerwijderenTest extends ProductTestCase
{
    private const URL = '/employee/products';

    /** V01. Alleen het gekozen product zonder bestellingen verdwijnt. */
    public function testV01EenProductVerwijderen(): void
    {
        $product = $this->product();
        $other = $this->product('Puntje');
        $this->delete(self::URL.'/'.$product->id)->assertRedirect(self::URL)
            ->assertSessionHas('success', 'Product verwijderd');
        $this->assertModelMissing($product);
        $this->assertModelExists($other);
        $this->get(self::URL)->assertOk()->assertDontSeeText('Testbol')->assertSeeText('Puntje');
    }

    /** V02. Zonder nummer mag de hele verzameling niet worden verwijderd. */
    public function testV02GeenProductnummer(): void
    {
        $product = $this->product();
        $this->delete(self::URL)->assertStatus(405);
        $this->assertModelExists($product);
    }

    /** V03. Een onbekend nummer raakt geen bestaande rij. */
    public function testV03OnbekendProduct(): void
    {
        $product = $this->product();
        $this->delete(self::URL.'/99999')->assertNotFound();
        $this->assertModelExists($product);
    }

    /** V04. Een klant kan een bestaand product niet verwijderen. */
    public function testV04KlantKanNietVerwijderen(): void
    {
        $product = $this->product();
        $this->asCustomer();
        $this->delete(self::URL.'/'.$product->id)->assertRedirect('/')
            ->assertSessionHas('error', 'Je hebt geen toegang tot het beheerportaal.');
        $this->assertModelExists($product);
    }
}
