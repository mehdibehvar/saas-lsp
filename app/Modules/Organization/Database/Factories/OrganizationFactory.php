<?php

namespace App\Modules\Organization\Database\Factories;

use App\Modules\Organization\Enums\OrganizationSize;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Modules\Organization\Entities\Organization;

class OrganizationFactory extends Factory
{
    protected $model = Organization::class;

    public function definition(): array
    {
        $faker_fa = \Faker\Factory::create('fa_IR');
        $name_en = $this->faker->unique()->name;
        $name_fa = $faker_fa->name;

        return [
            'owner_id' => 0,
            'parent_id' => null,
            'slug' => $name_en,
            'size' =>  $this->faker->randomElement(OrganizationSize::cases())->value,
            'name_en' => $name_en,
            'name_fa' => $name_fa,
            'logo_url' => '',
            'description' => $faker_fa->realText(rand(50, 75)),
            'supervisors_id' => null,
        ];
    }
}
