<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Support\SiteSettings;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /** Inserts defaults for missing keys only — never overwrites values edited in the admin. */
    public function run(): void
    {
        foreach (SiteSettings::DEFAULTS as $group => $values) {
            foreach ($values as $key => $value) {
                Setting::firstOrCreate(['key' => $key], ['group' => $group, 'value' => $value]);
            }
        }

        SiteSettings::flush();
    }
}
