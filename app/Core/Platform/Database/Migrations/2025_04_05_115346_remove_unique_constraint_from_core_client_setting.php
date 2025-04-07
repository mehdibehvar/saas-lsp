<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('core_client_settings', function (Blueprint $table) {
            $table->dropUnique(['key']);
        });
    }

    public function down(): void
    {
        $this->removeDuplicateKeys();
        Schema::table('core_client_settings', function (Blueprint $table) {
            $table->unique(columns: 'key');
        });
    }

    private function removeDuplicateKeys(): void
    {
        $latestIds = DB::table('core_client_settings')
            ->select(DB::raw('MAX(id) as id'))
            ->groupBy('key')
            ->pluck('id');

        DB::table('core_client_settings')
            ->whereNotIn('id', $latestIds)
            ->delete();
    }
};
