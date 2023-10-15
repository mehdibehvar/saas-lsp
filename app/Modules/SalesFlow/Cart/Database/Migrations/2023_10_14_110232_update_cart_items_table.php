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
        Schema::table('salesflow_cart_items', function (Blueprint $table) {
            $table->unsignedBigInteger("variant_id")->nullable()->after('entity_id');
            $table->string('variant_type')->nullable()->after('entity_id');
            $table->index(['variant_type', 'variant_id'], 'salesflow_cart_items_variant_type_variant_id_index');

            $table->unique(['cart_id', 'entity_type', 'entity_id', 'variant_type', 'variant_id'], 'salesflow_cart_items_unique_key');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('salesflow_cart_items', function (Blueprint $table) {
            $schemaManager = Schema::getConnection()->getDoctrineSchemaManager();
            $indexesFound  = $schemaManager->listTableIndexes('salesflow_cart_items');

            if (! array_key_exists('salesflow_cart_items_cart_id_foreign', $indexesFound)) {
                $table->index('cart_id', 'salesflow_cart_items_cart_id_foreign');
            }

            $table->dropMorphs('variant');
            $table->dropUnique('salesflow_cart_items_unique_key');
        });
    }
};
