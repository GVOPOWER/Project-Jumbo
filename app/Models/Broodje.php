<?php

/**
 * Broodje.php - Model voor broodjes in de bakkerij
 *
 * @author  Gio, Abdul
 * @date    2025-01-26
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Eloquent model voor de broodjes tabel
 *
 * @property int $id
 * @property string $naam
 * @property string $afbeelding
 */
class Broodje extends Model
{
    use HasFactory;

    /**
     * De velden die massaal toegewezen mogen worden
     *
     * @var array
     */
    protected $fillable = ['naam', 'afbeelding'];
}
