<?php

namespace App\Core\Bookmark\Database\Factories;

use App\Core\Bookmark\Entities\Bookmark;
use App\Core\Bookmark\Enums\AttachmentType;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookmarkFactory extends Factory
{
    protected $model = Bookmark::class;

    public function definition()
    {
        return [
            'user_id' => 0,
            'entity_id' => 0,
            'entity_type' => '',
            'ip' => $this->faker->ipv4(),
        ];
    }
}
