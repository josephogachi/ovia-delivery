<?php

namespace App\Models;

use App\Enums\Role;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'is_active'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    /** Only active staff with a valid role can open /admin. */
    public function canAccessPanel(Panel $panel): bool
    {
        return (bool) $this->is_active && $this->roleEnum() !== null;
    }

    public function roleEnum(): ?Role
    {
        return Role::tryFrom((string) $this->role);
    }

    public function hasPermission(string $permission): bool
    {
        $permissions = $this->roleEnum()?->permissions() ?? [];

        return in_array('*', $permissions, true) || in_array($permission, $permissions, true);
    }

    /** May this user move the order to its next step? (Delivered is a separate permission.) */
    public function canAdvance(Order $order): bool
    {
        $next = $order->nextStatus();

        if ($next === null || $order->order_status === 'cancelled') {
            return false;
        }

        return $next === 'delivered'
            ? $this->hasPermission('orders.deliver')
            : $this->hasPermission('orders.update_status');
    }
}