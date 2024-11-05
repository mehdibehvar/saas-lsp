<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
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
        $quiz = \App\Core\Quiz\Entities\Quiz::query()
            ->where('entity_type', '!=', 'lms_product_items')
            ->first();
        if ($quiz) {
            $quiz->questions()->forceDelete();
            $quiz->forceDelete();
        }

        Schema::table('quiz_quizzes', function (Blueprint $table) {
            $table->dropIndex('quiz_quizzes_entity_type_entity_id_index');
            $table->unsignedBigInteger('entity_id')->nullable(false)->change();
            $table->renameColumn('entity_id', 'product_item_id');
            $table->dropColumn('entity_type');
            $table->unique(['product_item_id']);
            $table->foreign('product_item_id')
                ->on('lms_product_items')
                ->references('id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('quiz_quizzes', function (Blueprint $table) {
            $table->dropForeign(['product_item_id']);
            $table->dropUnique(['product_item_id']);
            $table->string('entity_type', 256)->default('lms_product_items')->after('created_by');
            $table->unsignedBigInteger('product_item_id')->nullable()->change();
            $table->renameColumn('product_item_id', 'entity_id');
            $table->index(['entity_type', 'entity_id'], 'quiz_quizzes_entity_type_entity_id_index');
        });
    }
};
