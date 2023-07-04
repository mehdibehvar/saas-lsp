<?php

use App\Core\Platform\Enums\SettingType;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration{

    public function up()
    {
        // add type Enum && Entity to SettingType
        $enumValues = implode("', '", array_column(SettingType::cases(), 'value'));
        DB::statement("ALTER TABLE core_settings CHANGE COLUMN type type ENUM('$enumValues') NOT NULL");
    }

    public function down()
    {
        // remove type enum from SettingType
        $enumValues = array_column(SettingType::cases(), 'value');
        $enumValues = array_filter($enumValues, function ($elm) {
            return $elm != SettingType::Enum->value || $elm != SettingType::Entity->value;
        });
        $enumValues = implode("', '", $enumValues);
        DB::statement("ALTER TABLE core_settings CHANGE COLUMN type type ENUM('$enumValues') NOT NULL");
    }
};
