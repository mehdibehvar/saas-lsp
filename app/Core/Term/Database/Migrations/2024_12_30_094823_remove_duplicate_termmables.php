<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class RemoveDuplicateTermmables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('termmables')
        ->select('id', 'entity_id', 'entity_type', 'term_id', 'term_type')
        ->orderBy('id')
        ->chunk(1000, function ($rows) {
            $idsToDelete = [];
            
            foreach ($rows as $row) {
                // Identify duplicates in the chunk and add their IDs to delete list
                $duplicate = DB::table('termmables')
                    ->where('id', '<', $row->id)
                    ->where('entity_id', $row->entity_id)
                    ->where('entity_type', $row->entity_type)
                    ->where('term_id', $row->term_id)
                    ->where('term_type', $row->term_type)
                    ->exists();
    
                if ($duplicate) {
                    $idsToDelete[] = $row->id;
                }
            }
    
            // Delete identified duplicates in batch
            DB::table('termmables')->whereIn('id', $idsToDelete)->delete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // This migration is not reversible
    }
}
