<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Discount extends Model
{
    use HasFactory;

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

    protected $casts = [
        'original_price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'discount_value' => 'decimal:2',
        'valid_until' => 'date',
        'active' => 'boolean',
    ];

    const TYPE_PERCENTAGE = 'percentage';
    const TYPE_FIXED = 'fixed';
    const TYPE_BUY_ONE_GET_ONE = '1+1';
    const TYPE_SECOND_HALF = '2e_helft';
    const TYPE_SECOND_FREE = '2e_gratis';
    const TYPE_THREE_FOR_TWO = '3_halen_2_betalen';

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

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getDiscountLabelAttribute(): string
    {
        return match($this->discount_type) {
            self::TYPE_PERCENTAGE => "-{$this->discount_value}%",
            self::TYPE_FIXED => "-EUR " . number_format($this->discount_value, 2, ',', '.'),
            self::TYPE_BUY_ONE_GET_ONE => '1+1 GRATIS',
            self::TYPE_SECOND_HALF => '2e HALVE PRIJS',
            self::TYPE_SECOND_FREE => '2e GRATIS',
            self::TYPE_THREE_FOR_TWO => '3 HALEN 2 BETALEN',
            default => $this->label ?? '',
        };
    }

    public function calculateDiscountPrice(): float
    {
        $originalPrice = $this->original_price ?? ($this->product?->price ?? 0);
        
        return match($this->discount_type) {
            self::TYPE_PERCENTAGE => $originalPrice * (1 - ($this->discount_value / 100)),
            self::TYPE_FIXED => max(0, $originalPrice - $this->discount_value),
            self::TYPE_BUY_ONE_GET_ONE => $originalPrice,
            self::TYPE_SECOND_HALF => $originalPrice,
            self::TYPE_SECOND_FREE => $originalPrice,
            self::TYPE_THREE_FOR_TWO => $originalPrice,
            default => $this->discount_price ?? $originalPrice,
        };
    }

    public function isExternalImage(): bool
    {
        if (!$this->image) {
            return false;
        }
        return str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://');
    }

    public function getImageUrlAttribute(): ?string
    {
        if ($this->image) {
            if ($this->isExternalImage()) {
                return $this->image;
            }
            return asset('storage/' . $this->image);
        }
        return $this->product?->image_url;
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->name ?? $this->product?->name ?? 'Onbekend product';
    }

    public function getDisplayPriceAttribute(): float
    {
        return $this->original_price ?? $this->product?->price ?? 0;
    }
}
