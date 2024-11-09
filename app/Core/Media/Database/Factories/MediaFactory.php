<?php

namespace App\Core\Media\Database\Factories;
use App\Core\Media\Entities\File;
use App\Core\Media\Entities\MediaLibrary;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaStatusEnum;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class MediaFactory extends Factory
{
    protected $model = MediaLibrary::class;

    public function definition()
    {
        $file = File::factory()->create();

        return [
            'model_type' => $file->getMorphClass(),
            'model_id' => $file->id,
            'title' => $this->faker->word(),
            'uuid' => $this->faker->uuid(),
            'name' => $this->faker->word(),
            'file_name' => $this->faker->word(),
//            'original_name' => $this->faker->word(),
            'path' => parse_url($this->faker->imageUrl(), PHP_URL_PATH),
            'collection_name' => $this->faker->randomElement(MediaCollectionEnum::getValues()),
            'size' => $this->faker->numberBetween(1024,51200),
            'mime_type' => $this->faker->mimeType(),
            'disk' => 'public',
            'conversions_disk' => 'public',
            'status' => MediaStatusEnum::ACTIVE->value,
            'manipulations' => [],
            'custom_properties' => [
                'width' => $this->faker->numberBetween(100, 1000),
                'height' => $this->faker->numberBetween(100, 1000),
                'duration' => 0,
            ],
            'responsive_images' => [],
            'generated_conversions' => [],
            'order_column' => 1,
            'user_id' => User::factory()
        ];
    }

}
