<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration {
    public function up()
    {
        DB::table('accounting_documents')
            ->whereIn('id', function ($query) {
                $query->select('id')
                    ->from(
                        DB::raw('
                            (
                                SELECT
                                    id,
                                    ROW_NUMBER() OVER (
                                        PARTITION BY payment_id, entity_type, entity_id
                                        ORDER BY id
                                    ) AS row_num FROM accounting_documents
                            ) AS DuplicateRecords
                        ')
                    )
                    ->where('row_num', '>', 1);
            })
            ->delete()
        ;
    }

    public function down()
    {
    }
};
