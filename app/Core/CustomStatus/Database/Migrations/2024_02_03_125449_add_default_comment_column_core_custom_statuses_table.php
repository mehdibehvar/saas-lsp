<?php

use App\Core\CustomStatus\Enums\CustomStatusPosition;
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
        Schema::table('core_custom_statuses', function (Blueprint $table) {
            $table->text('default_comment')->nullable()->after('position');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('core_custom_statuses', function (Blueprint $table) {
            $table->dropColumn([
                'default_comment'
            ]);
        });
    }
};
