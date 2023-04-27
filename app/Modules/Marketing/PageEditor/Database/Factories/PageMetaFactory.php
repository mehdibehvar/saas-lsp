<?php

namespace App\Modules\Marketing\PageEditor\Database\Factories;

use App\Modules\Marketing\PageEditor\Entities\PageMeta;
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
