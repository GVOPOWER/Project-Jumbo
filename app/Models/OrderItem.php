<?php

/**
 * OrderItem.php - Model voor orderregels
 *
 * @author  Gio, Abdul
 * @date    2025-01-26
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Eloquent model voor de order_items tabel
 *
 * @property int $id
 * @property int $order_id
 * @property int $product_id
 * @property int $quantity
 * @property float $price
 */
class OrderItem extends Model
{
    use HasFactory;

    /**
     * De velden die massaal toegewezen mogen worden
     *
     * @var array
     */
    protected $fillable = ['order_id', 'product_id', 'quantity', 'price'];

    /**
     * De type-casts voor attributen
     *
     * @var array
     */
    protected $casts = [
        'price' => 'decimal:2',
    ];

    /**
     * Haal de bestelling op waar deze orderregel bij hoort
     *
     * @return BelongsTo
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Haal het product op van deze orderregel
     *
     * @return BelongsTo
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}