<?php

namespace App\Core\BI\Services\Types;

use App\Core\BI\Services\Enums\ColorEnum;
use Carbon\Carbon;

class Timeline extends BaseType
{
    private string $channelName = '';
    private string $eventName = '';
    private array $items = [];

    public function addItem(
        Carbon $dateTime,
        string $icon,
        string $title,
        ColorEnum $color,
        ?string $description = null,
        ?string $badgeName = null,
        ?string $badgeImage = null,
        ...$badges
    ): self {
        $key = $dateTime->format('Ymd');
        $date = $dateTime->timestamp;

        $badge_name = $badgeName;
        $badge_image = $badgeImage;

        $this->items[$key][] = compact('date', 'icon', 'title', 'description', 'color', 'badge_name', 'badge_image', 'badges');

        return $this;
    }

    public function addBadge(string $title, ColorEnum $color, ?string $icon = null): array
    {
        return compact('icon', 'title', 'color');
    }

    public function setChannelName(string $channelName): self
    {
        $this->channelName = $channelName;

        return $this;
    }

    public function setEventName(string $eventName): self
    {
        $this->eventName = $eventName;

        return $this;
    }

    public function getChannelName(): string
    {
        return $this->channelName;
    }

    public function getEventName(): string
    {
        return $this->eventName;
    }

    public function getOptions(): array
    {
        $this->options['channel_name'] = $this->channelName;
        $this->options['event_name'] = $this->eventName;

        $this->options['data'] = [];
        foreach ($this->items as $key => $items) {
            usort($items, function ($a, $b) {
                return $b['date'] - $a['date'];
            });
            $this->options['data'][] = compact('key', 'items');
        }
        return parent::getOptions();
    }
}
