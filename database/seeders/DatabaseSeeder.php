<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database. Safe to re-run: every seeder upserts.
     */
    public function run(): void
    {
        User::withoutGlobalScopes()->withTrashed()->updateOrCreate(['email' => 'henilcode@gmail.com'], [
            'name' => 'Henil Code',
            'password' => bcrypt('password'),
            'status' => true,
            'role' => 'admin',
            'deleted_at' => null,
        ]);
        User::withoutGlobalScopes()->withTrashed()->updateOrCreate(['email' => 'guest@gmail.com'], [
            'name' => 'Guest',
            'password' => bcrypt('password'),
            'status' => true,
            'role' => 'user',
            'deleted_at' => null,
        ]);

        $this->call([
            SettingSeeder::class,
            ProductSeeder::class,
            ServiceSeeder::class,
            TestimonialSeeder::class,
            PageSeeder::class,
            CatalogSeeder::class,
        ]);
    }
}
