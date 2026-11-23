<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    public function viewAny(User $user): bool { return $user->hasPermission('menu.manage'); }
    public function view(User $user, Category $model): bool { return $user->hasPermission('menu.manage'); }
    public function create(User $user): bool { return $user->hasPermission('menu.manage'); }
    public function update(User $user, Category $model): bool { return $user->hasPermission('menu.manage'); }
    public function delete(User $user, Category $model): bool { return $user->hasPermission('menu.manage'); }
    public function deleteAny(User $user): bool { return $user->hasPermission('menu.manage'); }
    public function restore(User $user, Category $model): bool { return $user->hasPermission('menu.manage'); }
    public function forceDelete(User $user, Category $model): bool { return $user->hasPermission('menu.manage'); }
}