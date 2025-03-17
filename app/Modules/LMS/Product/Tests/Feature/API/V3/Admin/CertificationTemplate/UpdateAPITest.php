<?php

namespace App\Modules\LMS\Product\Tests\Feature\API\V3\Admin\CertificationTemplate;

use App\Core\Media\Entities\File;
use App\Core\Media\Entities\MediaLibrary;
use App\Modules\LMS\Product\Entities\CertificationTemplate;
use Tests\APITestBase;

class UpdateAPITest extends APITestBase
{
    public function test_update_certification_template_successfully()
    {
        // Arrange
        $certificationTemplate = CertificationTemplate::factory()->create();

        // Act
        $response = $this->actingAsAdmin()
            ->putJson($this->getRoute($certificationTemplate->id), [
                'title' => $certificationTemplate->title,
                'content' => $certificationTemplate->content,
            ]);

        // Assert
        $this->assertSuccessAPIResponse($response);
        $response->assertJsonStructure([
            'result' => [
                'title',
                'content',
            ],
        ]);
        $this->assertDatabaseHas($certificationTemplate->getTable(), $certificationTemplate->only('title', 'content'));
    }

    private function getRoute(int $id): string
    {
        return route('lms.product.api.admin.v3.certification-template.update', ['id' => $id]);
    }
}