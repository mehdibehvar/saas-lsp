<?php

use App\Core\Quiz\Enums\AnswersheetStatus;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up()
    {
        // add survey to enum status
        $enumValues = implode("', '", array_column(AnswersheetStatus::cases(), 'value'));
        $default = AnswersheetStatus::Inprogress->value;
        DB::statement("ALTER TABLE quiz_answersheets CHANGE COLUMN status status ENUM('$enumValues') NOT NULL DEFAULT '$default'");
    }

    public function down()
    {
        // remove survey to enum status and unset default
        $enumValues = array_column(AnswersheetStatus::cases(), 'value');
        $enumValues = array_filter($enumValues, function ($elm) {
            return $elm != AnswersheetStatus::Survey->value;
        });
        $enumValues = implode("', '", $enumValues);
        DB::statement("ALTER TABLE quiz_answersheets CHANGE COLUMN status status ENUM('$enumValues') NOT NULL");
    }
};
