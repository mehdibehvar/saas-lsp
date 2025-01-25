<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class() extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        DB::table('core_settings')
            ->where('key', '_env_sms_verification_code_length')
            ->update([
                'is_private' => false,
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
    }
};
