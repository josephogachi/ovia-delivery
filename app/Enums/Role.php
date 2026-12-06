<?php

namespace App\Enums;

enum Role: string
{
    case Admin   = 'admin';
    case Manager = 'manager';
    case Kitchen = 'kitchen';
    case Rider   = 'rider';

    public function label(): string
    {
        return match ($this) {
            self::Admin   => 'Admin',
            self::Manager => 'Manager',
            self::Kitchen => 'Kitchen',
            self::Rider   => 'Rider',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Admin   => 'danger',
            self::Manager => 'primary',
            self::Kitchen => 'warning',
            self::Rider   => 'info',
        };
    }

    /**
     * What each role may do. "*" means everything.
     *
     * orders.view / orders.alerts      see orders / get the new-order alert
     * orders.update_status             move an order forward up to "out for delivery"
     * orders.deliver                   mark an order delivered
     * orders.cancel / orders.mark_paid cancel an order / record a payment by hand
     * customers.view / .reset_password see customers / set a new password for one
     * menu.manage / promotions.manage  dishes + categories / offers
     * dashboard.revenue                see money figures
     * settings.manage                  opening hours and delivery fee
     * payments.manage                  payment methods and gateway keys (admin only)
     * users.manage                     staff accounts and roles
     */
    public function permissions(): array
    {
        return match ($this) {
            self::Admin   => ['*'],
            self::Manager => [
                'orders.view', 'orders.alerts', 'orders.update_status', 'orders.deliver', 'orders.cancel', 'orders.mark_paid',
                'customers.view', 'customers.reset_password',
                'menu.manage', 'promotions.manage', 'dashboard.revenue', 'settings.manage',
            ],
            self::Kitchen => ['orders.view', 'orders.alerts', 'orders.update_status'],
            self::Rider   => ['orders.view', 'orders.deliver'],
        };
    }

    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $r) => [$r->value => $r->label()])->all();
    }
}