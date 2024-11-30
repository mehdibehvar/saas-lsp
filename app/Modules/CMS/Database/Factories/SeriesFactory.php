<?php

declare(strict_types=1);

namespace App\Modules\CMS\Database\Factories;

use App\Core\User\Entities\User;
use App\Modules\CMS\Entities\Series;
use App\Modules\CMS\Enums\SeriesStatus;
use App\Modules\CMS\Enums\SeriesType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Series>
 */
class SeriesFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Series::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title_fa = fake()->realText(50);
        $title_en = fake()->sentence();

        return [
            'slug'        => Str::slug($title_en),
            'title_fa'    => $title_fa,
            'title_en'    => $title_en,
            'type'        => fake()->randomElement(SeriesType::cases())->value,
            'description' => fake()->optional()->paragraph(),
            'thumbnail'   => null,
            'status'      => fake()->randomElement(SeriesStatus::cases())->value,
            'cache'       => null,
            'created_by'  => User::factory(),
        ];
    }

    /**
     * Indicate that the series is published.
     *
     * @return $this
     */
    public function published(): self
    {
        return $this->state(fn (array $attributes) => [
            'status' => SeriesStatus::Published->value,
        ]);
    }

    /**
     * Indicate that the series is a draft.
     *
     * @return $this
     */
    public function draft(): self
    {
        return $this->state(fn (array $attributes) => [
            'status' => SeriesStatus::Draft->value,
        ]);
    }

    /**
     * Indicate that the series is archived.
     *
     * @return $this
     */
    public function archived(): self
    {
        return $this->state(fn (array $attributes) => [
            'status' => SeriesStatus::Archived->value,
        ]);
    }
}
