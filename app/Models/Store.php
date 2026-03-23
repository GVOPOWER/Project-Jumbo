<?php

/**
 * Store.php - Model voor winkellocaties
 *
 * @author  Gio, Abdul
 * @date    2025-01-26
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Eloquent model voor de stores tabel
 *
 * @property int $id
 * @property string $name
 * @property string $address
 * @property string $city
 * @property string $postal_code
 * @property string|null $phone
 * @property string $opening_time
 * @property string $closing_time
 * @property bool $is_active
 */
class Store extends Model
{
    use HasFactory;

    /**
     * De velden die massaal toegewezen mogen worden
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'address',
        'city',
        'postal_code',
        'phone',
        'opening_time',
        'closing_time',
        'is_active',
    ];

    /**
     * De type-casts voor attributen
     *
     * @var array
     */
    protected $casts = [
        'opening_time' => 'datetime:H:i',
        'closing_time' => 'datetime:H:i',
        'is_active' => 'boolean',
    ];

    /**
     * Haal alle bestellingen op die bij deze winkel horen
     *
     * @return HasMany
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Haal het volledige adres op als een string
     *
     * @return string
     */
    public function getFullAddressAttribute(): string
    {
        return "{$this->address}, {$this->postal_code} {$this->city}";
    }
}
