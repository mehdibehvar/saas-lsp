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
     * Run the migrations.
     */
    public function up(): void
    {
        // First check if the index exists
        $sm      = Schema::getConnection()->getDoctrineSchemaManager();
        $indexes = $sm->listTableIndexes('core_terms');

        // Find and drop any existing unique index on these columns
        foreach ($indexes as $index) {
            if ($index->isUnique()
                && 0 === count(array_diff(['type', 'slug', 'module'], $index->getColumns()))) {
                Schema::table('core_terms', static function (Blueprint $table) use ($index): void {
                    $table->dropIndex($index->getName());
                });
            }
        }

        // Add a virtual column that will be 1 for non-deleted records and NULL for deleted ones
        if (!Schema::hasColumn('core_terms', 'active_flag')) {
            DB::statement('ALTER TABLE core_terms ADD active_flag TINYINT AS (IF(deleted_at IS NULL, 1, NULL)) STORED');
        }

        // Add unique index including the active_flag
        DB::statement('ALTER TABLE core_terms ADD UNIQUE INDEX core_terms_type_slug_module_unique (type, slug, module, active_flag)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop the unique index
        Schema::table('core_terms', static function (Blueprint $table): void {
            $table->dropIndex('core_terms_type_slug_module_unique');
        });

        // Drop the active_flag column if it exists
        if (Schema::hasColumn('core_terms', 'active_flag')) {
            DB::statement('ALTER TABLE core_terms DROP COLUMN active_flag');
        }

        // Restore the original unique constraint
        Schema::table('core_terms', static function (Blueprint $table): void {
            $table->unique(['type', 'slug', 'module']);
        });
    }
};
