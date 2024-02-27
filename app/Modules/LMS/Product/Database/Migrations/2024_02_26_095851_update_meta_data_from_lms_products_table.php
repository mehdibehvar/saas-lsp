<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        foreach (DB::table('lms_products')->cursor() as $cursor) {
            $meta = json_decode($cursor->meta, true);
            if (isset($meta['banner_url']) && is_string($meta['banner_url'])) {
                $title = '';
                $url = $meta['banner_url'];

                if (isset($meta['title'])) {
                    $title = $meta['title'];
                }

                $meta['banner_url'] = compact('title', 'url');
            }

            DB::table('lms_products')->where('id', $cursor->id)->update(['meta' => json_encode($meta, JSON_UNESCAPED_UNICODE)]);

            echo '-';
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
};
