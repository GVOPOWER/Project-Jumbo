<?php

/**
 * @author Codex (lokale VOEP-oefening)
 * @date 2026-12-17
 */

namespace Tests\Unit;

use App\Models\Product;
use PHPUnit\Framework\TestCase;

final class ProductStatusTest extends TestCase
{
    /** U01. Ook de tekstwaarde "0" uit het formulier wordt een echte boolean. */
    public function testU01ProductBewaartDeKeuzeAlsBoolean(): void
    {
        $product = new Product(['available' => '0']);
        self::assertFalse($product->available);
        $product->fill(['available' => '1']);
        self::assertTrue($product->available);
    }
}
