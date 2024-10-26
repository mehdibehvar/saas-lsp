<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('lms_products', function (Blueprint $table) {
            $table->dropColumn('sale_starts_at');
            $table->dropColumn('demo_items');
            $table->dropColumn('requires_crm');
            $table->dropColumn('access_type');

            $table->json('free_access')->nullable()->after('interviewer_ids');
            $table->boolean('required_interview')->default(0)->after('free_access');
            $table->boolean('is_downloadable')->default(0)->after('required_interview');
            $table->unsignedSmallInteger('sale_days')->nullable()->after('is_downloadable');
            $table->unsignedSmallInteger('cycle_days')->nullable()->after('sale_days');
            $table->unsignedBigInteger('supertype')->change()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('lms_products', function (Blueprint $table) {
            $table->dropColumn([
                'free_access',
                'required_interview',
                'is_downloadable',
                'sale_days',
                'cycle_days',
            ]);

            $table->dateTime('sale_starts_at')->nullable();
            $table->unsignedInteger('demo_items')->nullable();
            $table->boolean('requires_crm')->nullable();
            $table->unsignedTinyInteger('access_type');
        });
    }
};
