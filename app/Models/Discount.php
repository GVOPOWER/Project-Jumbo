<?php

/**
 * Discount.php - Model voor kortingen en aanbiedingen
 *
 * @author  Gio, Abdul
 * @date    2025-01-26
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Eloquent model voor de discounts tabel
 *
 * @property int $id
 * @property int|null $product_id
 * @property string|null $name
 * @property string $discount_type
 * @property float|null $discount_value
 * @property string|null $label
 * @property string|null $description
 * @property float|null $original_price
 * @property float|null $discount_price
 * @property string|null $image
 * @property string|null $valid_until
 * @property bool $active
 */
class Discount extends Model
{
    use HasFactory;

    /**
     * De velden die massaal toegewezen mogen worden
     *
     * @var array
     */
    protected $fillable = [
        'product_id',
        'name',
        'discount_type',
        'discount_value',
        'label',
        'description',
        'original_price',
        'discount_price',
        'discount_percentage',
        'image',
        'valid_until',
        'active',
    ];

    /**
     * De type-casts voor attributen
     *
     * @var array
     */
    protected $casts = [
        'original_price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'discount_value' => 'decimal:2',
        'valid_until' => 'date',
        'active' => 'boolean',
    ];

    // Constanten voor kortingstypes
    const TYPE_PERCENTAGE = 'percentage';
    const TYPE_FIXED = 'fixed';
    const TYPE_BUY_ONE_GET_ONE = '1+1';
    const TYPE_SECOND_HALF = '2e_helft';
    const TYPE_SECOND_FREE = '2e_gratis';
    const TYPE_THREE_FOR_TWO = '3_halen_2_betalen';

    /**
     * Geef een array terug met alle beschikbare kortingstypes en hun labels
     *
     * @return array
     */
    public static function discountTypes(): array
    {
        return [
            self::TYPE_PERCENTAGE => 'Percentage korting',
            self::TYPE_FIXED => 'Vaste korting (EUR)',
            self::TYPE_BUY_ONE_GET_ONE => '1+1 Gratis',
            self::TYPE_SECOND_HALF => '2e halve prijs',
            self::TYPE_SECOND_FREE => '2e gratis',
            self::TYPE_THREE_FOR_TWO => '3 halen, 2 betalen',
        ];
    }

    /**
     * Haal het product op dat bij deze korting hoort
     *
     * @return BelongsTo
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Genereer een leesbaar kortingslabel op basis van het type
     *
     * @return string
     */
    public function getDiscountLabelAttribute(): string
    {
        return match($this->discount_type)
        {
            self::TYPE_PERCENTAGE => "-{$this->discount_value}%",
            self::TYPE_FIXED => "-EUR " . number_format($this->discount_value, 2, ',', '.'),
            self::TYPE_BUY_ONE_GET_ONE => '1+1 GRATIS',
            self::TYPE_SECOND_HALF => '2e HALVE PRIJS',
            self::TYPE_SECOND_FREE => '2e GRATIS',
            self::TYPE_THREE_FOR_TWO => '3 HALEN 2 BETALEN',
            default => $this->label ?? '',
        };
    }

    /**
     * Bereken de kortingsprijs op basis van het type en de waarde
     *
     * @return float
     */
    public function calculateDiscountPrice(): float
    {
        $originalPrice = $this->original_price ?? ($this->product?->price ?? 0);

        return match($this->discount_type)
        {
            self::TYPE_PERCENTAGE => $originalPrice * (1 - ($this->discount_value / 100)),
            self::TYPE_FIXED => max(0, $originalPrice - $this->discount_value),
            self::TYPE_BUY_ONE_GET_ONE => $originalPrice,
            self::TYPE_SECOND_HALF => $originalPrice,
            self::TYPE_SECOND_FREE => $originalPrice,
            self::TYPE_THREE_FOR_TWO => $originalPrice,
            default => $this->discount_price ?? $originalPrice,
        };
    }

    /**
     * Controleer of de afbeelding een externe URL is
     *
     * @return bool
     */
    public function isExternalImage(): bool
    {
        if (!$this->image)
        {
            return false;
        }

        return str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://');
    }

    /**
     * Haal de volledige afbeelding-URL op
     *
     * @return string|null
     */
    public function getImageUrlAttribute(): ?string
    {
        if ($this->image)
        {
            if ($this->isExternalImage())
            {
                return $this->image;
            }

            return asset('storage/' . $this->image);
        }

        return $this->product?->image_url;
    }

    /**
     * Haal de weergavenaam op (productnaam als fallback)
     *
     * @return string
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->name ?? $this->product?->name ?? 'Onbekend product';
    }

    /**
     * Haal de weergaveprijs op (originele prijs of productprijs)
     *
     * @return float
     */
    public function getDisplayPriceAttribute(): float
    {
        return $this->original_price ?? $this->product?->price ?? 0;
    }
}
