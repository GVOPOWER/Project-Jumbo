<?php

/**
 * @author Codex (lokale VOEP-oefening)
 * @date 2026-12-17
 */

namespace Tests\Feature\Voep;

use App\Models\Category;
use App\Models\Product;

final class WinkellijstTest extends ProductTestCase
{
    /** H01. De teller naast Brood mag geen verborgen artikelen meetellen. */
    public function testH01GeenAanbodBetekentNulBroodjes(): void
    {
        $product = $this->product();
        $product->update(['available' => false]);
        $this->asCustomer();
        $this->get('/products')->assertOk()->assertDontSeeText('Testbol')
            ->assertSeeText('0 producten gevonden')
            ->assertViewHas('categories', fn ($list) => $list->find($this->category->id)->products_count === 0);
    }

    /** H02. Een filter verandert alleen het aantal resultaten, niet het totale aanbod. */
    public function testH02EenResultaatBijTweeBeschikbareProducten(): void
    {
        $this->product();
        $this->product('Puntje')->update(['available' => false]);
        $other = Category::create(['name' => 'Gebak']);
        Product::create(['name' => 'Taartje', 'price' => '3.50', 'category_id' => $other->id]);
        $this->asCustomer();
        $this->get('/products?category='.$this->category->id)->assertOk()
            ->assertSeeText('Testbol')->assertDontSeeText('Puntje')->assertDontSeeText('Taartje')
            ->assertSeeText('1 product gevonden')
            ->assertSeeTextInOrder(['Alle bakkerijproducten', '(2)', 'Brood', '(1)', 'Gebak', '(1)']);
    }

    /** H03. Bij een fout in de prijs gaat de keuze van de medewerker niet verloren. */
    public function testH03UitgevinktBlijftUitNaPrijsfout(): void
    {
        $url = '/employee/products/create';
        $this->from($url)->post('/employee/products', $this->form(['price' => '0.00', 'available' => '0']))
            ->assertRedirect($url)->assertSessionHasErrors('price');
        $this->get($url)->assertOk()->assertSee('type="checkbox" name="available" value="1"', false)
            ->assertDontSee('name="available" value="1" checked', false);
        $this->assertDatabaseCount('products', 0);
    }
}
