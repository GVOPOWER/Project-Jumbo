<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'price', 'category_id', 'description', 'image'];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Check if the image is an external URL
     */
    public function isExternalImage(): bool
    {
        if (!$this->image) {
            return false;
        }

        return str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://');
    }

    /**
     * Get the full image URL
     */
    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }

        if ($this->isExternalImage()) {
            return $this->image;
        }

        return asset('storage/' . $this->image);
    }
}
