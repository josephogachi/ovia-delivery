<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function viewAny(User $user): bool { return $user->hasPermission('orders.view'); }
    public function view(User $user, Order $order): bool { return $user->hasPermission('orders.view'); }

    // orders come from customers; staff move them along with the buttons, not by editing
    public function create(User $user): bool { return false; }
    public function update(User $user, Order $order): bool { return false; }
    public function delete(User $user, Order $order): bool { return false; }
    public function deleteAny(User $user): bool { return false; }
}