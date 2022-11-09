<?php

namespace Modules\CMS\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Modules\CMS\Enums\TermType;

class TermFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = \Modules\CMS\Entities\Term::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $faker_fa = \Faker\Factory::create('fa_IR');
        $name_en = $this->faker->unique()->name;
        $name_fa = $faker_fa->name;
        return [
            'type' => $this->faker->randomElement(TermType::cases())->value,
            'slug' => Str::slug($name_en),
            'name_en' => $name_en,
            'name_fa' => $name_fa,
            'related_keywords' => null,
            'content' => $faker_fa->realText(rand(50, 200)),
            'media' => null,
            'meta' => null,
            'is_tech' => $this->faker->boolean(),
            'parent_id' => null,
        ];
    }
}

