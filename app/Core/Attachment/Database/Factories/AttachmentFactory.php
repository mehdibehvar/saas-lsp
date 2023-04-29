<?php

namespace App\Core\Attachment\Database\Factories;
use Carbon\Carbon;
use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Enums\AttachmentType;
use Illuminate\Database\Eloquent\Factories\Factory;

class AttachmentFactory extends Factory
{
    protected $model = Attachment::class;

    public function definition()
    {
        return [
            'title' => $this->faker->sentence(),
            'url' => $this->faker->imageUrl(),
            'size' => $this->faker->numberBetween(1024,51200),
            'duration' => $this->faker->numberBetween(60,1200),
            'stream_service' => 'kavimo',
            'stream_id' => 0,
            'type' => $this->faker->randomElement(AttachmentType::cases()),
            'created_by' => 0,
        ];
    }
}
