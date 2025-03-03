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
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migration.
     */
    public function up(): void
    {
        DB::table('cms_posts')
            ->whereNotNull('persona_ids')
            ->orderBy('id')
            ->chunkById(1000, static function ($posts): void {
                $personableRecords = [];

                foreach ($posts as $post) {
                    $personaIds = json_decode($post->persona_ids ?? '[]', true);

                    foreach ($personaIds as $personaId) {
                        $personableRecords[] = [
                            'persona_id'  => $personaId,
                            'entity_id'   => $post->id,
                            'entity_type' => 'cms_posts',
                        ];
                    }
                }

                // Insert records in chunks
                foreach (array_chunk($personableRecords, 1000) as $chunk) {
                    DB::table('core_personables')->insert($chunk);
                }
            })
        ;

        // Remove the persona_ids column
        Schema::table('cms_posts', static function (Blueprint $table): void {
            $table->dropColumn('persona_ids');
        });
    }

    /**
     * Reverse the migration.
     */
    public function down(): void
    {
        // Add back the persona_ids column
        Schema::table('cms_posts', static function (Blueprint $table): void {
            $table->json('persona_ids')->nullable()->after('deadline');
        });

        // Get all relationships from core_personables and process in chunks
        DB::table('core_personables')
            ->where('entity_type', 'cms_posts')
            ->orderBy('entity_id')
            ->chunkById(1000, static function ($relationships): void {
                $groupedRelations = $relationships->groupBy('entity_id');

                foreach ($groupedRelations as $postId => $relations) {
                    $personaIds = $relations->pluck('persona_id')->toArray();

                    DB::table('cms_posts')
                        ->where('id', $postId)
                        ->update([
                            'persona_ids' => json_encode($personaIds),
                        ])
                    ;
                }
            })
        ;

        // Remove the relationships from core_personables in chunks
        DB::table('core_personables')
            ->where('entity_type', 'cms_posts')
            ->orderBy('id')
            ->chunkById(1000, static function ($records): void {
                $ids = $records->pluck('id')->toArray();
                DB::table('core_personables')->whereIn('id', $ids)->delete();
            })
        ;
    }
};
