<?php

namespace App\Policies;

use App\Models\Address;
use App\Models\User;

class AddressPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Address $address): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function update(User $user, Address $address): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, Address $address): bool
    {
        return $user->role === 'admin';
    }

    public function restore(User $user, Address $address): bool
    {
        return $user->role === 'admin';
    }

    public function forceDelete(User $user, Address $address): bool
    {
        return $user->role === 'admin';
    }
}
