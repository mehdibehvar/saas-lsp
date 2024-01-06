<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class() extends Migration
{
    public function up()
    {
        DB::table('salesflow_carts')
            ->whereIn('status', ['expired', 'failed', 'canceled'])
            ->update([
                'status' => 'draft',
            ]);
    }

    public function down()
    {
    }
};
