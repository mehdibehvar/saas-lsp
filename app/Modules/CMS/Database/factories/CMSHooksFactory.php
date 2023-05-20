<?php

namespace App\Modules\CMS\Database\factories;

use App\Core\Persona\Entities\Persona;
use App\Modules\CMS\Entities\CMSHooks;
use App\Modules\CMS\Enums\HookStatus;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;


class CMSHooksFactory extends Factory
{
    protected $model = CMSHooks::class;

    public function definition()
    {
        $faker_fa = \Faker\Factory::create('fa_IR');
        $title_en = $this->faker->unique()->realText(rand(30, 150));
        $title_fa = $faker_fa->realText(rand(30, 150));

        return [
            'slug' => Str::slug($title_en),
            'title_fa' => $title_fa,
            'title_en' => $title_en,
            'description' => $faker_fa->realText(800),
            'file' => 'examples/file.pdf',
            'banner' => 'examples/banner.jpg',
            'persona_ids' => json_encode((Persona::take(rand(1, 3))->pluck('id') ?? Persona::factory()->count(3)->create()->pluck('id')->toArray())),
            'status' => $this->faker->randomElement(HookStatus::cases())->value,
        ];
    }
}

