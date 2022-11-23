<?php

namespace Core\Persona\Tests\Feature;

use Tests\TestCase;

class StorePersonaTest extends TestCase
{
    public function testStore()
    {
        $response = $this->post(route('persona.store'), [
            'name' => 'test',
            'description' => 'test desc',
            'is_active' => 0,
            'persona_answers' => [
                1 => [1],
                2 => [2],
                3 => [3,1],
                4 => [4],
                7 => [2],
                8 => [4,3],
                9 => [3],
                10 => [4],
            ],
        ]);

        dd($response);
    }
}
