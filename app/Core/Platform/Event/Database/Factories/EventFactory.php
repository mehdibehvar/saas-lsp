<?php

namespace App\Core\Platform\Event\Database\Factories;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Platform\Event\Entities\Event;
use App\Services\EventsMapService;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Arr;

class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        $event = Arr::random(EventsMapService::getInstance()->getEvents());

        return [
            'name' => $this->faker->name(),
            'module' => $this->faker->word(),
            'interface' => BusinessEvent::class,
            'event' => $event,
            'name_en' => class_basename($event),
            'name_fa' => $this->faker->word(),
        ];
    }
}
