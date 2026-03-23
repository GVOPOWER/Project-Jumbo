<?php

/**
 * User.php - Model voor gebruikers van de webshop
 *
 * @author  Gio, Abdul
 * @date    2025-01-26
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Eloquent model voor de users tabel met authenticatie
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property string|null $role
 * @property string|null $phone
 * @property string|null $address
 * @property string|null $city
 * @property string|null $postal_code
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * De velden die massaal toegewezen mogen worden
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'city',
        'postal_code',
    ];

    /**
     * De velden die verborgen moeten worden bij serialisatie
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * De type-casts voor attributen
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Controleer of de gebruiker een administrator is
     *
     * @return bool
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Controleer of de gebruiker een medewerker of administrator is
     *
     * @return bool
     */
    public function isEmployee(): bool
    {
        return $this->role === 'employee' || $this->role === 'admin';
    }

    /**
     * Controleer of de gebruiker een klant is
     *
     * @return bool
     */
    public function isCustomer(): bool
    {
        return $this->role === 'customer' || $this->role === null;
    }

    /**
     * Haal alle bestellingen op van deze gebruiker
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
