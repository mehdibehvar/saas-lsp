<?php

namespace App\Modules\LMS\Product\Tests\Feature\Web\Admin\CertificationTemplate;

use App\Core\Media\Entities\MediaLibrary;
use App\Modules\LMS\Product\Entities\CertificationTemplate;
use Tests\WebTestBase;

class EditTest extends WebTestBase
{
    public function test_edit_certification_template_successfully()
    {
        // Arrange
        $certificationTemplate = CertificationTemplate::factory()->has(MediaLibrary::factory(), 'media')->create();

        // Act
        $response = $this->actingAsAdmin()
            ->get($this->getRoute($certificationTemplate->id));

        // Assert
        $response->assertOk();
        $response->assertSee($certificationTemplate->title);
        $response->assertSee($certificationTemplate->content);
        $response->assertViewIs('modules.lms.certification_template.form');
    }

    private function getRoute(int $id): string
    {
        return route('lms.product.certification_template.edit', ['identifier' => $id]);
    }
}