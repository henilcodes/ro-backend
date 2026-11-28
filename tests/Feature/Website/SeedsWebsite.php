<?php

namespace Tests\Feature\Website;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Storage;

trait SeedsWebsite
{
    protected function seedWebsite(): void
    {
        config(['seeding.download_media' => false]);
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);
    }

    protected function admin(): User
    {
        return User::withoutGlobalScopes()->where('role', 'admin')->firstOrFail();
    }

    protected function staff(): User
    {
        return User::withoutGlobalScopes()->where('role', 'user')->firstOrFail();
    }
}
