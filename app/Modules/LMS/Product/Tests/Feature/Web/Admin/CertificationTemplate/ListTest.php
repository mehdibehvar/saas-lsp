<?php

namespace App\Modules\LMS\Product\Tests\Feature\Web\Admin\CertificationTemplate;

use App\Core\Media\Entities\MediaLibrary;
use App\Modules\LMS\Product\Entities\CertificationTemplate;
use Tests\WebTestBase;

class ListTest extends WebTestBase
{
    public function test_list_certification_templates_successfully()
    {
        // Arrange
        CertificationTemplate::factory()->has(MediaLibrary::factory(), 'media')->count(5)->create([
            'title' => 'best'
        ]);
        CertificationTemplate::factory()->has(MediaLibrary::factory(), 'media')->count(2)->create([
            'title' => $title = 'test'
        ]);

        // Act
        $response = $this->actingAsAdmin()
            ->get($this->getRoute(['s' => $title]));

        // Assert
        $response->assertOk();
        $response->assertSee($title);
        $response->assertDontSee('best');
        $response->assertViewIs('modules.lms.certification_template.list');
    }

    private function getRoute(array $filters = []): string
    {
        return route('lms.product.certification_template.list', $filters);
    }
}