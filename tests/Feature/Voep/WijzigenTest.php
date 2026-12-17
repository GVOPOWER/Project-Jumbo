<?php

/**
 * @author Codex (lokale VOEP-oefening)
 * @date 2026-12-17
 */

namespace Tests\Feature\Voep;

final class WijzigenTest extends ProductTestCase
{
    private const URL = '/employee/products';

    /** W01. Dezelfde rij krijgt de nieuwe naam en prijs. */
    public function testW01NaamEnPrijsWijzigen(): void
    {
        $product = $this->product();
        $url = self::URL.'/'.$product->id;
        $this->get($url.'/edit')->assertOk()->assertSee('Testbol');
        $this->put($url, $this->form(['name' => 'Speltbol', 'price' => '2.79']))
            ->assertRedirect(self::URL)->assertSessionHas('success', 'Product bijgewerkt');
        $this->assertDatabaseCount('products', 1);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Speltbol', 'price' => '2.79']);
        $this->get(self::URL)->assertOk()->assertSeeText('Speltbol')->assertSeeText('€2,79')
            ->assertDontSeeText('Testbol');
    }

    /** W02. Ook de nieuwe naam mag niet worden opgeslagen als de categorie ontbreekt. */
    public function testW02ZonderCategorie(): void
    {
        $product = $this->product();
        $url = self::URL.'/'.$product->id;
        $this->from($url.'/edit')->put($url, $this->form(['name' => 'Speltbol', 'category_id' => '']))
            ->assertRedirect($url.'/edit')->assertSessionHasErrors('category_id');
        $this->assertDatabaseHas('products', ['id' => $product->id] + $this->form());
    }

    /** W03. Een cent boven het maximum mag geen gedeeltelijke wijziging geven. */
    public function testW03TeHogePrijs(): void
    {
        $product = $this->product();
        $url = self::URL.'/'.$product->id;
        $this->from($url.'/edit')->put($url, $this->form(['name' => 'Speltbol', 'price' => '10000.00']))
            ->assertRedirect($url.'/edit')->assertSessionHasErrors('price');
        $this->assertDatabaseHas('products', ['id' => $product->id] + $this->form());
    }

    /** W04. Ook een geldige prijswijziging is voor een klant verboden. */
    public function testW04KlantKanNietWijzigen(): void
    {
        $product = $this->product();
        $this->asCustomer();
        $this->put(self::URL.'/'.$product->id, $this->form(['price' => '2.79']))
            ->assertRedirect('/')->assertSessionHas('error', 'Je hebt geen toegang tot het beheerportaal.');
        $this->assertDatabaseHas('products', ['id' => $product->id] + $this->form());
    }
}
