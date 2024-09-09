<?php

use App\Core\Term\Enums\TermModule;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $modules = implode("', '", array_column(TermModule::cases(), 'value'));
        DB::statement("
                ALTER TABLE `core_terms` CHANGE `module` `module` ENUM('$modules')
                CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL;
            ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $modules = implode("', '", array_column(TermModule::cases(), 'value'));
        DB::statement("
                ALTER TABLE `core_terms` CHANGE `module` `module` ENUM('$modules')
                CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL;
            ");
    }
};
