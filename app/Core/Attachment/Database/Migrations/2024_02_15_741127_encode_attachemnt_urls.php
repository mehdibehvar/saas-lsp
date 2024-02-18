<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up()
    {
        DB::table('core_attachments')
            ->select(['id', 'url'])
            ->chunkById(
                100,
                function ($results) {
                    foreach ($results as $result) {
                        DB::table('core_attachments')
                            ->where('id', '=', $result->id)
                            ->update(['url' => $this->encode($result->url)]);
                    }
                }
            );
    }

    public function down()
    {
    }

    public function encode(string $url): string
    {
        return implode(
            "/",
            array_map("rawurlencode", explode("/", $url))
        );
    }
};
