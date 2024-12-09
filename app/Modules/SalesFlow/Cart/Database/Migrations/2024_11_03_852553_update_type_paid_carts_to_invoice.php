<?php

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    public function up()
    {
        // Type 3 is invoiced
        DB::table('salesflow_carts')
            ->where('status', '=', 'paid')
            ->update(['type' => 3])
        ;
    }

    public function down()
    {
    }
};
