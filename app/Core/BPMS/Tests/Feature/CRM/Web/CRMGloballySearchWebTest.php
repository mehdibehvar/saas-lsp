<?php

namespace App\Core\BPMS\Tests\Feature\CRM\Web;

use Tests\APITestBase;

class CRMGloballySearchWebTest extends APITestBase
{
    public function test_globally_search_with_different_param(): void
    {
    	// Arrange


    	// Act
    	$response = $this->actingAsAdmin()
    		->get($this->getRoute());

    	// Asserts
    }

    private function getRoute(): string
    {
        return route('bpms.workflow.globallySearch');
    }
}
