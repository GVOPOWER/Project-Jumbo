<?php

/**
 * @author Codex (lokale VOEP-oefening)
 * @date 2026-12-17
 */

namespace Tests\Feature\Voep;

final class BeschikbaarheidTest extends ProductTestCase
{
    private const URL = '/employee/products';

    /** T01. Een nieuw, uitgevinkt product blijft alleen in beheer zichtbaar. */
    public function testT01NieuwProductUitvinken(): void
    {
        $this->post(self::URL, $this->form(['available' => '0']))
            ->assertRedirect(self::URL)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('products', ['name' => 'Testbol', 'available' => 0]);
        $this->get(self::URL)->assertOk()->assertSeeText('Testbol')->assertSeeText('Niet beschikbaar');
        $this->asCustomer();
        $this->get('/products')->assertOk()->assertDontSeeText('Testbol');
    }

    /** T02. De medewerker kan hetzelfde product tijdelijk verbergen en terugzetten. */
    public function testT02BeschikbaarheidUitEnWeerAan(): void
    {
        $product = $this->product();
        $url = self::URL.'/'.$product->id;
        $this->put($url, $this->form(['available' => '0']))->assertRedirect(self::URL);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'available' => 0]);
        $this->get('/products')->assertOk()->assertDontSeeText('Testbol');
        $this->put($url, $this->form())->assertRedirect(self::URL);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'available' => 1]);
        $this->assertDatabaseCount('products', 1);
        $this->asCustomer();
        $this->get('/products')->assertOk()->assertSeeText('Testbol');
    }

    /** T03. Een waarde buiten 0 of 1 levert een fout over het juiste veld op. */
    public function testT03OngeldigeWaardeGeweigerd(): void
    {
        $this->post(self::URL, $this->form(['available' => '2']))->assertSessionHasErrors('available');
        $this->assertDatabaseCount('products', 0);
        $product = $this->product();
        $this->put(self::URL.'/'.$product->id, $this->form(['available' => '2', 'name' => 'Speltbol']))
            ->assertSessionHasErrors('available');
        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Testbol', 'available' => 1]);
    }

    /** T04. Bij een prijswijziging zonder status blijft de bestaande keuze behouden. */
    public function testT04OntbrekendVeldHoudtStatusVast(): void
    {
        $product = $this->product();
        $product->available = false;
        $product->save();
        $form = $this->form(['price' => '2.79']);
        unset($form['available']);
        $this->patch(self::URL.'/'.$product->id, $form)->assertRedirect(self::URL);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'available' => 0, 'price' => '2.79']);
    }

    /** T05. Eerst de standaardwaarde 0, daarna de checkbox met waarde 1. */
    public function testT05BeideFormulierenSturenUitgevinktOokEenWaarde(): void
    {
        $product = $this->product();
        foreach ([self::URL.'/create', self::URL.'/'.$product->id.'/edit'] as $url)
        {
            $this->get($url)->assertOk()->assertSeeInOrder([
                'type="hidden" name="available" value="0"',
                'type="checkbox" name="available" value="1"',
            ], false);
        }
    }
}
