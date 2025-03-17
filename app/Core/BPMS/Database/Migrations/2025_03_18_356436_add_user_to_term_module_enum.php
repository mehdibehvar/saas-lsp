<?php

namespace BPM\Database\Migrations;

use App\Core\Platform\Enums\SettingType;
use App\Core\Term\Enums\TermType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration{
    public function up(): void
    {
        DB::statement("
                ALTER TABLE `core_terms` CHANGE `module` `module`
                    ENUM('cms', 'lms', 'shop', 'OKBTopic', 'support', 'general', 'portfolio', 'user')
                CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL;
            ");
    }

    public function down(): void
    {
        DB::statement("
                ALTER TABLE `core_terms` CHANGE `module` `module`
                    ENUM('cms', 'lms', 'shop', 'OKBTopic', 'support', 'general', 'portfolio')
                CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL;
            ");
    }
};
