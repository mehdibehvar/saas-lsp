<?php

use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Enums\ShortLinkSource;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    public function up()
    {
        ShortLink::query()
            ->where('source', '=', 'no-utm')
            ->update(['source' => null]);

        // add linkedin, eita, bale, app and remove no-utm
        $enumValues = implode("', '", array_column(ShortLinkSource::cases(), 'value'));
        DB::statement("ALTER TABLE core_shortlinks CHANGE COLUMN source source ENUM('$enumValues') DEFAULT NULL");
    }

    public function down()
    {
        ShortLink::query()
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
