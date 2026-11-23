<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Customer extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'phone', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    /** 0712 345 678, +254712345678, 254712345678, 712345678  ->  254712345678 */
    public static function normalizePhone(string $raw): string
    {
        $d = preg_replace('/\D+/', '', $raw);

        if (str_starts_with($d, '0') && strlen($d) === 10) {
            return '254' . substr($d, 1);
        }
        if (strlen($d) === 9 && in_array($d[0], ['7', '1'], true)) {
            return '254' . $d;
        }

        return $d;
    }

    public static function isValidPhone(string $normalized): bool
    {
        return (bool) preg_match('/^254[17]\d{8}$/', $normalized);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function firstName(): string
    {
        return explode(' ', trim($this->name))[0];
    }
}