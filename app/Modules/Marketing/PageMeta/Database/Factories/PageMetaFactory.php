<?php

namespace App\Modules\Marketing\PageMeta\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PageMetaFactory extends Factory
{
    protected $model = PageMeta::class;

    public function definition()
    {
        $fakerFa = \Faker\Factory::create('fa_IR');

        return [

        ];
    }
}
