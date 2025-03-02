<?php

namespace App\Modules\LMS\Enrollment\Tests\Feature\API\V3\Client\Enrollment;

use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Services\FilterBuilderService;
use Tests\APITestBase;

class IndexAPITest extends APITestBase
{
    public function test_guest_cannot_access_purchased_courses()
    {
        // Arrange
        $user = User::factory()->create();
        Enrollment::factory()->for($user)->count(1)->create();
        $filter = (new FilterBuilderService())
            ->addComparisonFilter('entity_type', '=', 'lms_products')
            ->addComparisonFilter('is_on_sale', '=', true)
            ->includeRelation(['entity'])
            ->addSort('last_log_date', 'desc')
            ->setPerPage(1);

        // Act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute($filter->getFilters()));

        // Assert
        $response->assertStatus(403);
        $response->assertJsonPath('message', __('auth.not_logged_in'));
    }

    public function test_authenticated_user_can_see_purchased_courses()
    {
        // Arrange
        $user = User::factory()->create();
        $enrollments = Enrollment::factory()
            ->for($user)
            ->count(5)
            ->sequence(
                ['last_log_date' => now()->subDays(1)->toDateTimeString()],
                ['last_log_date' => now()->subDays(4)->toDateTimeString()],
                ['last_log_date' => now()->subDays(3)->toDateTimeString()],
                ['last_log_date' => now()->subDays(2)->toDateTimeString()],
                ['last_log_date' => now()->subDays(5)->toDateTimeString()],
            )
            ->create();

        $filter = (new FilterBuilderService())
            ->addComparisonFilter('entity_type', '=', 'lms_products')
            ->addComparisonFilter('is_on_sale', '=', true)
            ->includeRelation(['entity'])
            ->addSort('last_log_date', 'desc')
            ->setPerPage(5);

        // Act
        $response = $this->actingAsClient($user)
            ->getJson($this->getRoute($filter->getFilters()));

        // Assert
        $this->assertSuccessAPIResponse($response);
        $response->assertJsonCount(5, 'result');
        $response->assertJsonPath('meta.pagination.total', 5);
        $response->assertJsonStructure([
            'result' => [
                '*' => [
                    'id',
                    'progress_percent',
                    'entity' => [
                        'id',
                        'title',
                        'title_short',
                        'description',
                        'item_count',
                        'icon_multi_color',
                        'icon_single_color',
                    ],
                ]
            ],
        ]);
        foreach ($enrollments->sortByDesc('last_log_date') as $index => $enrollment) {
            $response->assertJsonPath("result.$index.id", $enrollment->id);
        }
    }

    private function getRoute(array $filters): string
    {
        return route('lms.enrollment.api.client.v3.enrollment.index', $filters);
    }
}