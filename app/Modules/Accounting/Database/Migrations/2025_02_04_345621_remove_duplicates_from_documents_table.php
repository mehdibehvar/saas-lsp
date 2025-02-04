<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration {
    public function up()
    {
        $duplicateDocuments = DB::table('accounting_documents')
            ->select(
                [
                    'entity_type',
                    'entity_id',
                    'payment_id'
                ]
            )
            ->selectRaw('COUNT(id) AS count')
            ->selectRaw('GROUP_CONCAT(id) as ids')
            ->groupBy('payment_id', 'entity_type', 'entity_id')
            ->having('count', '>', 1)
            ->get()
        ;

        foreach ($duplicateDocuments as $duplicateDocument) {
            $ids = explode(',', $duplicateDocument->ids);
            unset($ids[0]);
            DB::table('accounting_documents')
                ->whereIn('id', $ids)
                ->delete()
            ;
        }
    }

    public function down()
    {
    }
};
