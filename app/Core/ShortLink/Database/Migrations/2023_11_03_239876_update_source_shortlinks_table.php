<?php

use App\Core\ShortLink\Enums\ShortLinkSource;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up()
    {
        DB::table('core_shortlinks')
            ->where('source', '=', 'no-utm')
            ->update(['source' => null]);

        // add linkedin, eita, bale, app and remove no-utm
        $enumValues = implode("', '", array_column(ShortLinkSource::cases(), 'value'));
        DB::statement("ALTER TABLE core_shortlinks CHANGE COLUMN source source ENUM('$enumValues') DEFAULT NULL");
    }

    public function down()
    {
        DB::table('core_shortlinks')
            ->whereIn('source', [
                ShortLinkSource::Linkedin->value,
                ShortLinkSource::Eita->value,
                ShortLinkSource::App->value,
                ShortLinkSource::Bale->value,
            ])
            ->update(['source' => null]);

        // remove linkedin, eita, bale, app.
        $enumValues = array_column(ShortLinkSource::cases(), 'value');
        $enumValues = array_filter($enumValues, function ($elm) {
            return !in_array($elm, [
                ShortLinkSource::Linkedin->value,
                ShortLinkSource::Eita->value,
                ShortLinkSource::Bale->value,
                ShortLinkSource::App->value,
            ]);
        });
        $enumValues = implode("', '", $enumValues);
        DB::statement("ALTER TABLE core_shortlinks CHANGE COLUMN source source ENUM('$enumValues') DEFAULT null");
    }
};
