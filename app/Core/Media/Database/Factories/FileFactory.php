<?php

namespace App\Core\Media\Database\Factories;
use App\Core\Media\Entities\File;
use Illuminate\Database\Eloquent\Factories\Factory;

class FileFactory extends Factory
{
    protected $model = File::class;

    public function definition()
    {
        return [
            'unique_id' => create_unique_id(),
        ];
    }

}
