<?php

use App\Core\ShortLink\Enums\ShortLinkSource;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('core_shortlinks', function (Blueprint $table) {
            $table->enum('source', array_column(ShortLinkSource::cases(), 'value'))
                ->nullable()
                ->default(ShortLinkSource::NoUTM->value)
                ->after('clicks');
        });
    }

    public function down()
    {
        Schema::table('core_shortlinks', function (Blueprint $table) {
            $table->dropColumn('source');
        });
    }
};
