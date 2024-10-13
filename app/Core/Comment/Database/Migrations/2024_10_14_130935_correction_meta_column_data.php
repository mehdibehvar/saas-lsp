<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('core_comments')
            ->whereNotNull('meta')
            ->chunkById(1000, static function ($comments): void {
                foreach ($comments as $comment) {
                    $meta = json_decode($comment->meta, true);
                    if (is_string($meta)) {
                        $meta = json_decode($meta, true);
                        if (JSON_ERROR_NONE === json_last_error() && is_array($meta)) {
                            DB::table('core_comments')
                                ->where('id', $comment->id)
                                ->update([
                                    'meta' => $meta,
                                ])
                            ;
                        }
                    }
                }
            })
        ;
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('core_comments')
            ->whereNotNull('meta')
            ->chunkById(1000, static function ($comments): void {
                foreach ($comments as $comment) {
                    $meta = $comment->meta;
                    if (is_array($meta)) {
                        $meta = json_encode($meta);
                        DB::table('core_comments')
                            ->where('id', $comment->id)
                            ->update([
                                'meta' => $meta,
                            ])
                        ;
                    }
                }
            })
        ;
    }
};
