<?php

namespace App\Policies;

use App\Models\Promotion;
use App\Models\User;

class PromotionPolicy
{
    public function viewAny(User $user): bool { return $user->hasPermission('promotions.manage'); }
    public function view(User $user, Promotion $model): bool { return $user->hasPermission('promotions.manage'); }
    public function create(User $user): bool { return $user->hasPermission('promotions.manage'); }
    public function update(User $user, Promotion $model): bool { return $user->hasPermission('promotions.manage'); }
    public function delete(User $user, Promotion $model): bool { return $user->hasPermission('promotions.manage'); }
    public function deleteAny(User $user): bool { return $user->hasPermission('promotions.manage'); }
    public function restore(User $user, Promotion $model): bool { return $user->hasPermission('promotions.manage'); }
    public function forceDelete(User $user, Promotion $model): bool { return $user->hasPermission('promotions.manage'); }
}