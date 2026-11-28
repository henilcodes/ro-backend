<?php

namespace App\Policies;

use App\Models\OrderAddress;
use App\Models\User;

class OrderAddressPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, OrderAddress $orderAddress): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function update(User $user, OrderAddress $orderAddress): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, OrderAddress $orderAddress): bool
    {
        return $user->role === 'admin';
    }

    public function restore(User $user, OrderAddress $orderAddress): bool
    {
        return $user->role === 'admin';
    }

    public function forceDelete(User $user, OrderAddress $orderAddress): bool
    {
        return $user->role === 'admin';
    }
}
