<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('languages', function (Blueprint $table): void {
            $table->char('key', 5)->charset('utf8mb4')->collation('utf8mb4_general_ci')->comment('This key is used to set the local language in the framework')->primary();
            $table->string('name', 100)->charset('utf8mb4')->collation('utf8mb4_general_ci')->nullable(false);
            $table->string('icon', 20)->charset('utf8mb4')->collation('utf8mb4_general_ci')->nullable();
            $table->tinyInteger('status')->comment('0 -> in-active, 1 -> active')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('languages');
    }
};
