<?php

/**
 * Employee.php - Model voor medewerkers
 *
 * @author  Gio, Abdul
 * @date    2025-01-26
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Eloquent model voor de employees tabel met authenticatie
 *
 * @property int $id
 * @property string $username
 * @property string $password
 * @property string $name
 * @property string $role
 */
class Employee extends Authenticatable
{
    use HasFactory;

    /**
     * De velden die massaal toegewezen mogen worden
     *
     * @var array
     */
    protected $fillable = ['username', 'password', 'name', 'role'];

    /**
     * De velden die verborgen moeten worden bij serialisatie
     *
     * @var array
     */
    protected $hidden = ['password'];
}
