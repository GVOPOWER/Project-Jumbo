<?php

/**
 * Product.php - Model voor producten in de webshop
 *
 * @author  Gio, Abdul
 * @date    2025-01-26
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Eloquent model voor de products tabel
 *
 * @property int $id
 * @property string $name
 * @property float $price
 * @property bool $available
 * @property int $category_id
 * @property string|null $description
 * @property string|null $image
 */
class Product extends Model
{
    use HasFactory;

    /**
     * De velden die massaal toegewezen mogen worden
     *
     * @var array
     */
    protected $fillable = ['name', 'price', 'category_id', 'description', 'image', 'available'];

    /**
     * De type-casts voor attributen
     *
     * @var array
     */
    protected $casts = [
        'price' => 'decimal:2',
        'available' => 'boolean',
    ];

    /**
     * Haal de categorie op waar dit product bij hoort
     *
     * @return BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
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
        if (!$this->image)
        {
            return null;
        }

        if ($this->isExternalImage())
        {
            return $this->image;
        }

        return asset('storage/' . $this->image);
    }
}
