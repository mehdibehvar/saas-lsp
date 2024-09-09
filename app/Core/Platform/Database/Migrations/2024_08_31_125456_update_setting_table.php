<?php

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration {
    public function up()
    {
        DB::statement("
            ALTER TABLE core_settings CHANGE COLUMN type type
                ENUM(
                    'number', 'text', 'textarea', 'json', 'date',
                    'boolean', 'select', 'radio', 'checkbox',
                    'email', 'file', 'enum', 'entity', 'color'
                )
                NOT NULL
        ");
    }

    public function down()
    {
        DB::statement("
            ALTER TABLE core_settings CHANGE COLUMN type type
                ENUM(
                    'number', 'text', 'textarea', 'json', 'date',
                    'boolean', 'select', 'radio', 'checkbox',
                    'email', 'file', 'enum', 'entity'
                )
                NOT NULL
        ");
    }
};
