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

use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermModule;
use App\Core\Term\Enums\TermType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migration.
     */
    public function up(): void
    {
        // Find all tags that don't have general module
        $nonGeneralTags = Term::where('type', TermType::Tag->value)
            ->where('module', '!=', TermModule::General->value)
            ->get();

        foreach ($nonGeneralTags as $nonGeneralTag) {
            // Find if there's a matching general tag with the same slug
            $generalTag = Term::where('type', TermType::Tag->value)
                ->where('module', TermModule::General->value)
                ->where('slug', $nonGeneralTag->slug)
                ->first();

            if ($generalTag) {
                // Update all termmables relations to point to the general tag
                DB::table('termmables')
                    ->where('term_id', $nonGeneralTag->id)
                    ->update(['term_id' => $generalTag->id]);

                // Delete the non-general tag
                $nonGeneralTag->delete();
            } else {
                // If no matching general tag exists, update this tag to be general
                $nonGeneralTag->update(['module' => TermModule::General->value]);
            }
        }
    }

    /**
     * Reverse the migration.
     * 
     * Note: This migration cannot be reversed as it involves data consolidation
     */
    public function down(): void
    {
        // This migration cannot be reversed
    }
};
