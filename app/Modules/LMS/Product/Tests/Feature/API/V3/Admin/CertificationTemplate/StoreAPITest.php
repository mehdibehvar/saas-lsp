<?php

namespace App\Modules\LMS\Product\Tests\Feature\API\V3\Admin\CertificationTemplate;

use App\Core\Media\Entities\File;
use App\Core\Media\Entities\MediaLibrary;
use App\Modules\LMS\Product\Entities\CertificationTemplate;
use Tests\APITestBase;

class StoreAPITest extends APITestBase
{
    public function test_store_certification_template_successfully()
    {
        // Arrange
        $certificationTemplate = CertificationTemplate::factory()->make();
        $file = File::factory()->create();
        $media = MediaLibrary::factory()->for($file, 'model')->create();

        // Act
        $response = $this->actingAsAdmin()
            ->postJson($this->getRoute(), [
                'title' => $certificationTemplate->title,
                'content' => $certificationTemplate->content,
                'unique_id' => $file->unique_id,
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
        $this->assertDatabaseHas($media->getTable(), ['model_type' => $certificationTemplate->getTable(), 'model_id' => $response->json('result.id')]);
    }

    private function getRoute(): string
    {
        return route('lms.product.api.admin.v3.certification-template.store');
    }
}