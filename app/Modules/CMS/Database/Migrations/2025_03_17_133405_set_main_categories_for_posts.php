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

use App\Core\Term\Enums\TermType;
use App\Modules\CMS\Entities\Post;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Process posts in chunks to avoid memory issues
        DB::table('cms_posts')
            ->leftJoin('termmables', function ($join) {
                $join->on('cms_posts.id', '=', 'termmables.entity_id')
                    ->where('termmables.entity_type', 'cms_posts')
                    ->where('termmables.term_type', TermType::Category->value)
                    ->where('termmables.is_main', true);
            })
            ->whereNull('cms_posts.deleted_at')
            ->whereNull('termmables.id') // Only select posts without a main category
            ->select('cms_posts.*')
            ->orderBy('cms_posts.id')
            ->chunkById(100, static function ($posts): void {
                foreach ($posts as $post) {
                    // Case 1: Set the first category as main if post has categories
                    $firstCategory = DB::table('termmables')
                        ->where('entity_id', $post->id)
                        ->where('entity_type', 'cms_posts')
                        ->where('term_type', TermType::Category->value)
                        ->first()
                    ;

                    if ($firstCategory) {
                        DB::table('termmables')
                            ->where('id', $firstCategory->id)
                            ->update([
                                'is_main' => true,
                            ])
                        ;

                        Log::info("Set first category as main for post ID: {$post->id}");

                        continue;
                    }

                    // Case 2: If post has related posts, get a category from one of them
                    $relatedPostIds = DB::table('core_related_entities')
                        ->where('entity_id', $post->id)
                        ->where('entity_type', Post::class)
                        ->first()
                    ;

                    if (!empty($relatedPostIds)) {
                        $relatedPostIds = $relatedPostIds->related_entities['post'] ?? [];
                        if (!empty($relatedPostIds)) {
                            $relatedPostCategory = DB::table('termmables')
                                ->whereIn('entity_id', $relatedPostIds)
                                ->where('entity_type', 'cms_posts')
                                ->where('term_type', TermType::Category->value)
                                ->first()
                            ;

                            if ($relatedPostCategory) {
                                // Create a new termmable entry with the category from related post
                                DB::table('termmables')->insert([
                                    'term_id'     => $relatedPostCategory->term_id,
                                    'entity_id'   => $post->id,
                                    'entity_type' => 'cms_posts',
                                    'term_type'   => TermType::Category->value,
                                    'is_main'     => true,
                                    'created_at'  => now(),
                                    'updated_at'  => now(),
                                ]);

                                Log::info("Set category from related post for post ID: {$post->id}");

                                continue;
                            }
                        }
                    }

                    // Case 3: Set a random category as main
                    $randomCategory = DB::table('core_terms')
                        ->where('type', TermType::Category->value)
                        ->where('module', 'cms')
                        ->inRandomOrder()
                        ->first()
                    ;

                    if ($randomCategory) {
                        DB::table('termmables')->insert([
                            'term_id'     => $randomCategory->id,
                            'entity_id'   => $post->id,
                            'entity_type' => 'cms_posts',
                            'term_type'   => TermType::Category->value,
                            'is_main'     => true,
                            'created_at'  => now(),
                            'updated_at'  => now(),
                        ]);

                        Log::info("Set random category for post ID: {$post->id}");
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
        // This migration is not reversible as it modifies data
    }
};
