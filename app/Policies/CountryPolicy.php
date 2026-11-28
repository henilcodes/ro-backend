<?php

namespace App\Policies;

use App\Models\User;
use App\Models\World\Country;

class CountryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function view(User $user, Country $country): bool
    {
        return $user->role === 'admin';
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function update(User $user, Country $country): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, Country $country): bool
    {
        return $user->role === 'admin';
    }

    public function restore(User $user, Country $country): bool
    {
        return $user->role === 'admin';
    }

    public function forceDelete(User $user, Country $country): bool
    {
        return $user->role === 'admin';
    }
}
