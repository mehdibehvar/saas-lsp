<?php

use Illuminate\Database\Migrations\Migration;


return new class extends Migration {
    public function up(): void
    {
        $user = DB::table('users')
            ->where('email', 'god@loghman.solutions')
            ->orWhere('mobile', '09129619077')
            ->first();

        if ($user) {
            $employee = DB::table('hr_employees')
                ->where('user_id', $user->id)
                ->first();
            $platformOwnerPosition = DB::table('hr_positions')
                ->where('name_en', "platform_owner")
                ->first();

            if (!$employee && $platformOwnerPosition) {
                DB::table('hr_employees')->insertOrIgnore([
                    'user_id' => $user->id,
                    'full_name' => $user->real_name,
                    'salary' => 1000000,
                    'contract_type' => 'full_time',
                    'status' => 'hired',
                    'position_id' => $platformOwnerPosition->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

    }

    public function down(): void
    {
        DB::table('hr_employees')
            ->where('user_id', function ($query) {
                $query->select('id')
                    ->from('users')
                    ->where('email', 'god@loghman.solutions')
                    ->orWhere('mobile', '09129619077')
                    ->limit(1);
            })
            ->delete();
    }
};
