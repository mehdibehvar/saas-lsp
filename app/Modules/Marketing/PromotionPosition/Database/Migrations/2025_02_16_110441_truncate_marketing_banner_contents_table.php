<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration {

    public function up(): void
    {
        DB::table('marketing_banner_contents')->truncate();
    }

    public function down(): void
    {

    }
};
