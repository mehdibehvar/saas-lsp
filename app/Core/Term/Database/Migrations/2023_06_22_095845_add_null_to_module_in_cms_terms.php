<?php

use App\Core\Term\Enums\TermModule;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('core_terms', function (Blueprint $table) {
            DB::statement("ALTER TABLE `core_terms` MODIFY `module` ENUM('cms', 'lms', 'shop', 'OKBTopic', 'support', 'general') NOT NULL");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('core_terms', function (Blueprint $table) {
            DB::statement("ALTER TABLE `core_terms` MODIFY `module` ENUM('cms', 'lms', 'shop', 'OKBTopic', 'support') NOT NULL");
        });
    }
};
