<?php

use App\Core\Access\Entities\Role;
use App\Core\Access\Enums\RoleLevel;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    public function up(): void
    {
        $platformOwnerPosition = DB::table('hr_positions')
            ->where('name_en', "platform_owner")
            ->first();

        if (!$platformOwnerPosition) {
            $roles = DB::table('user_roles')
                ->where('level', RoleLevel::Manager)
                ->pluck('id')
                ->toArray();

            DB::table('hr_positions')->insertOrIgnore([
                'id' => 42,
                'name_fa' => 'مالک پلتفرم',
                'name_en' => 'platform_owner',
                'is_hiring' => 0,
                'hidden' => true,
                'roles' => json_encode($roles),
                'meta' => '{"min_salary": 10000, "max_salary": 10000}',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('hr_positions')
            ->where("name_en", "platform_owner")
            ->delete();

    }
};
