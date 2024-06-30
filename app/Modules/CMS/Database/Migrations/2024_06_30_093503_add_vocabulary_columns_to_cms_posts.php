<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('cms_posts', function (Blueprint $table) {
            $table->string('vocabulary_en')->nullable()->after('thumbnail');
            $table->string('vocabulary_fa')->nullable()->after('thumbnail');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('cms_posts', function (Blueprint $table) {
            $table->dropColumn([
                'vocabulary_en',
                'vocabulary_fa',
            ]);
        });
    }
};
