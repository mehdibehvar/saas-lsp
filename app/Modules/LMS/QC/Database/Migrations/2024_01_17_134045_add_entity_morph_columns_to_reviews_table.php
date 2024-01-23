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
        DB::statement("DROP PROCEDURE IF EXISTS check_comment_or_rate;");
        DB::statement("DROP TRIGGER IF EXISTS check_comment_or_rate_before_insert;");
        DB::statement("DROP TRIGGER IF EXISTS check_comment_or_rate_before_update;");

        Schema::table('lms_reviews', function (Blueprint $table) {
            $table->unsignedBigInteger('entity_id')->after('id');
            $table->string('entity_type', 191)->after('id');
            $table->index(['entity_type', 'entity_id'], 'lms_reviews_entity_type_entity_id_index');
            $table->softDeletes();
        });
        DB::statement("ALTER TABLE `lms_reviews` MODIFY `rate` TINYINT UNSIGNED NOT NULL;");
        DB::statement("UPDATE lms_reviews SET entity_type = 'lms_product_items', entity_id = item_id;");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('lms_reviews', function (Blueprint $table) {
            $table->dropMorphs('entity');
            $table->dropSoftDeletes();
        });

        DB::statement("ALTER TABLE `lms_reviews` MODIFY `rate` TINYINT UNSIGNED NULL;");
    }
};
