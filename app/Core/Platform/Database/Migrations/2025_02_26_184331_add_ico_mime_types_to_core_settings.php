<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $setting = DB::table('core_settings')
            ->where('key', '=','media_collection_mime_types_image')
            ->first();
        if ($setting) {
            $mimeTypes = json_decode($setting->value);
            $mimeTypes[] = 'image/x-icon';
            $mimeTypes[] = 'image/vnd.microsoft.icon';

            DB::table('core_settings')
                ->where('key', 'media_collection_mime_types_image')
                ->update(['value' => json_encode($mimeTypes)]);
        }
    }

    public function down(): void
    {
        $setting = DB::table('core_settings')
            ->where('key', '=', 'media_collection_mime_types_image')
            ->first();
        if ($setting) {
            $mimeTypes = json_decode($setting->value);
            $mimeTypes = array_diff($mimeTypes, ['image/x-icon', 'image/vnd.microsoft.icon']);

            DB::table('core_settings')
                ->where('key', 'media_collection_mime_types_image')
                ->update(['value' => json_encode($mimeTypes)]);
        }
    }
};
