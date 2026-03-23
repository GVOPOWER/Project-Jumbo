<?php

/**
 * Order.php - Model voor bestellingen
 *
 * @author  Gio, Abdul
 * @date    2025-01-26
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Eloquent model voor de orders tabel
 *
 * @property int $id
 * @property string $customer_name
 * @property string|null $customer_email
 * @property string|null $customer_phone
 * @property string|null $notes
 * @property string $status
 * @property float $total
 * @property int|null $user_id
 * @property int|null $store_id
 */
class Order extends Model
{
    use HasFactory;

    /**
     * De velden die massaal toegewezen mogen worden
     *
     * @var array
     */
    protected $fillable = ['customer_name', 'customer_email', 'customer_phone', 'notes', 'status', 'total', 'user_id', 'store_id'];

    /**
     * De type-casts voor attributen
     *
     * @var array
     */
    protected $casts = [
        'total' => 'decimal:2',
    ];

    /**
     * Haal alle orderregels op die bij deze bestelling horen
     *
     * @return HasMany
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Haal de gebruiker op die deze bestelling heeft geplaatst
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Haal de winkel op waar deze bestelling wordt afgehaald
     *
     * @return BelongsTo
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }
}