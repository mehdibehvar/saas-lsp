<?php

use App\Core\User\Entities\User;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    public function up(): void
    {
            $userInfo = [
                'real_name' => 'خدای پلتفرم',
                'display_name' => 'خدای پلتفرم',
                'email' => 'god@loghman.solutions',
                'mobile' => '09129619077',
                'slug' => 'god',
                'password' => bcrypt('U7qkmbDKKD6jFIRTrymzh6XduebqKjuB'),
                'meta' => json_encode([
                    'mobile_verified' => true,
                    'email_verified' => true,
                ]),
            ];

            $user = DB::table('users')
                ->where('email', $userInfo['email'])
                ->orWhere('mobile', $userInfo['mobile'])
                ->first();

            if (!$user) {
                DB::table('users')->insertOrIgnore([
                    'real_name' => $userInfo['real_name'],
                    'display_name' => $userInfo['display_name'],
                    'slug' => $userInfo['slug'],
                    'email' => $userInfo['email'],
                    'mobile' => $userInfo['mobile'],
                    'password' => $userInfo['password'],
                    'meta' => $userInfo['meta'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

    public function down(): void
    {
        $user = User::where('email', 'god@loghman.solutions')
            ->orWhere('mobile', '09129619077')
            ->first();

        $user?->delete();
    }
};
