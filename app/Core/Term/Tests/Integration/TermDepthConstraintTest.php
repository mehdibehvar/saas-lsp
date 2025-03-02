<?php

declare(strict_types=1);

namespace App\Core\Term\Tests\Integration;

use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermModule;
use App\Core\Term\Enums\TermType;
use Tests\TestCase;

/**
 * Integration tests for Term depth constraints.
 * Tests the business rule that terms cannot exceed maximum allowed depth.
 *
 * @author Behnam Moradi
 *
 * @internal
 *
 * @coversNothing
 */
final class TermDepthConstraintTest extends TestCase
{
    /**
     * Test that term creation fails when exceeding maximum depth.
     * Verifies that terms cannot exceed the maximum allowed depth of 2 levels.
     * 
     * @author Behnam Moradi
     */
    public function test_term_creation_fails_when_exceeding_max_depth(): void
    {
        // Create a root term
        $rootTerm = Term::factory()->create([
            'type' => TermType::Category->value,
            'module' => TermModule::CMS->value,
        ]);

        // Create a child term (level 1)
        $childTerm = Term::factory()->create([
            'parent_id' => $rootTerm->id,
            'type' => TermType::Category->value,
            'module' => TermModule::CMS->value,
        ]);

        // Create a grandchild term (level 2)
        $grandchildTerm = Term::factory()->create([
            'parent_id' => $childTerm->id,
            'type' => TermType::Category->value,
            'module' => TermModule::CMS->value,
        ]);

        // Try to create a great-grandchild term (level 3)
        $this->expectException(\RuntimeException::class);
        // or whatever exception your service throws for max depth violation

        Term::factory()->create([
            'parent_id' => $grandchildTerm->id,
            'type' => TermType::Category->value,
            'module' => TermModule::CMS->value,
        ]);
    }
}
