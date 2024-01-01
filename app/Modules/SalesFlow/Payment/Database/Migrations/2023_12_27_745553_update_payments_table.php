<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        DB::table('salesflow_payments')
            ->select(['id', 'error_message'])
            ->whereNotNull('error_message')
            ->chunkById(
                100,
                function ($results) {
                    foreach ($results as $result) {
                        $messages = json_decode($result->error_message);
                        $messages = $messages ?? $result->error_message;
                        DB::table('salesflow_payments')
                            ->where('id', '=', $result->id)
                            ->update(
                                ['error_message' => json_encode((array)$messages, JSON_UNESCAPED_UNICODE)]
                            );
                    }
                }
            );
    }

    public function down()
    {
    }
};
