<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $records = DB::table('lms_products')
            ->select(['slug', DB::raw('COUNT(id) as count')])
            ->whereNull('deleted_at')
            ->groupBy('slug')
            ->having('count', '>', 1)
            ->get();

        foreach ($records as $record) {
            $products = DB::table('lms_products')
                ->where('slug', $record->slug)
                ->whereNull('deleted_at')
                ->orderBy('created_at')
                ->get();
            foreach ($products->skip(1) as $index => $product) {
                DB::table('lms_products')
                    ->where('slug', $record->slug)
                    ->where('id', $product->id)
                    ->update(['slug' => $product->slug.'-'.$index]);
            }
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
