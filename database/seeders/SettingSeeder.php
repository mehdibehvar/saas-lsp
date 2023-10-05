<?php

namespace Database\Seeders;

use App\Core\Platform\Entities\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run()
    {
        // Remove duplicate settings
        Setting::query()
            ->whereIn('key', [
                'default_user_role', 'social_auth_info', 'is_registration_active',
                'max_simultaneous_logins', 'must_verified_fields', 'related_contents_update_frequency'
            ])
            ->delete();
    }
}
