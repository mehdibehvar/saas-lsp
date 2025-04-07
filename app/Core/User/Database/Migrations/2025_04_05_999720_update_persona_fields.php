<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration{
    public function up()
    {
        DB::table('core_personables')
            ->where('entity_type', '=', 'users')
            ->select([
                         DB::raw('MIN(persona_id) as persona'),
                         'entity_id as user_id'
                     ])
            ->groupBy('user_id')
            ->chunkById(
                25,
                function ($data) {
                    foreach ($data as $item) {
                        DB::table('users')
                            ->where('id', $item->user_id)
                            ->update(['persona_id' => $item->persona]);
                    }
                },
                'user_id'
            );

        DB::table('core_personables')
            ->where('entity_type', '=', 'users')
            ->delete();
    }

    public function down()
    {
    }
};
