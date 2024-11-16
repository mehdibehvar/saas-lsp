<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $user = \App\Core\User\Entities\User::query()->firstOrCreate([
            'mobile' => '09123456789',
        ], [
            'real_name' => 'مدرس',
            'display_name' => 'مدرس',
            'email' => 'planetteacher@gmail.com',
            'password' => 'planet3456789',
            'meta' => [
                'mobile_verified' => true,
                'email_verified' => true,
            ],
        ]);
        $products = DB::table('lms_products')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('users')
                    ->join('lms_product_faculty', 'users.id', '=', 'lms_product_faculty.user_id')
                    ->whereRaw('lms_products.id = lms_product_faculty.product_id')
                    ->where('lms_product_faculty.type', '=', 1)
                    ->where('lms_product_faculty.is_main', '=', 1)
                    ->whereNull('users.deleted_at');
            })
            ->whereNull('lms_products.deleted_at')
            ->get();

        foreach ($products as $product) {
            DB::table('lms_product_faculty')->insert([
                'user_id' => $user->id,
                'product_id' => $product->id,
                'type' => 1,
                'level' => 3,
                'is_main' => 1,
                'created_at' => now()->toDateTimeString(),
                'updated_at' => now()->toDateTimeString(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
};
