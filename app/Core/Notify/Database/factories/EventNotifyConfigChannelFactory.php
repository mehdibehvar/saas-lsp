<?php

namespace App\Core\Notify\Database\factories;

use App\Core\Notify\Entities\EventNotifyConfig;
use App\Core\Notify\Entities\EventNotifyConfigChannel;
use App\Core\Notify\Enums\EmailTheme;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Platform\Event\Entities\Event;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Arr;

class EventNotifyConfigChannelFactory extends Factory
{
    protected $model = EventNotifyConfigChannel::class;

    public function definition(): array
    {
        return [
            'event_notify_config_id' => EventNotifyConfig::factory(),
            'channel' => Arr::random(NotificationChannel::cases()),
            'email_subject' => $this->faker->word(),
            'email_theme' => Arr::random(EmailTheme::cases()),
            'message' => $this->faker->sentence(),
        ];
    }

    public function withChannel(NotificationChannel $channel): static
    {
        return $this->state(fn (array $attributes) => [
            'channel' => $channel,
        ]);
    }
}
