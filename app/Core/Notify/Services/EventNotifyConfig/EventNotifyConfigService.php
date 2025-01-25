<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Notify\Services\EventNotifyConfig;

use App\Core\Notify\DTOs\EventNotifyConfigDTO;
use App\Core\Notify\Entities\EventNotifyConfig;
use App\Core\Notify\Entities\EventNotifyConfigChannel;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Mappers\EventNotifyConfigChannelMapper;
use App\Core\Notify\Mappers\EventNotifyConfigMapper;
use App\Core\Notify\Mappers\NotifyContentMapper;
use Illuminate\Support\Collection;

class EventNotifyConfigService
{
    public function create(
        EventNotifyConfigDTO $configData,
    ): EventNotifyConfig {
        $eventNotifyConfig = EventNotifyConfigMapper::entityMap(
            new EventNotifyConfig(),
            $configData
        );
        $eventNotifyConfig->save();

        if (empty($configData->channels)) {
            return $eventNotifyConfig;
        }
        $channels = $this->storeNotifyConfigChannels($configData, $eventNotifyConfig);

        return $eventNotifyConfig;
    }

    public function update(
        EventNotifyConfig $eventNotifyConfig,
        EventNotifyConfigDTO $configData,
    ): EventNotifyConfig {
        $eventNotifyConfig = EventNotifyConfigMapper::entityMap(
            $eventNotifyConfig,
            $configData
        );
        $eventNotifyConfig->save();

        if (empty($configData->channels)) {
            $this->deactivateEventConfig($eventNotifyConfig);

            return $eventNotifyConfig;
        }
        $this->disableUnselectedChannels($eventNotifyConfig, $configData->channels);
        $channels = $this->storeNotifyConfigChannels($configData, $eventNotifyConfig);

        return $eventNotifyConfig;
    }

    private function findNotifyConfigChannel(
        EventNotifyConfig $eventNotifyConfig,
        mixed $channel
    ): ?EventNotifyConfigChannel {
        return $eventNotifyConfig
            ->channels
            ->where('channel', '=', $channel)
            ->first() ?? new EventNotifyConfigChannel()
        ;
    }

    private function storeNotifyConfigChannels(
        EventNotifyConfigDTO $configData,
        EventNotifyConfig $eventNotifyConfig
    ): Collection {
        $content = NotifyContentMapper::fromEventNotifyConfigDTO($configData);
        foreach ($content->getChannels() as $channel) {
            $channel       = NotificationChannel::from($channel);
            $notifyChannel = EventNotifyConfigChannelMapper::entityMap(
                eventNotifyConfig  : $eventNotifyConfig,
                notifyConfigChannel: $this->findNotifyConfigChannel($eventNotifyConfig, $channel),
                content            : $content,
                channel            : $channel
            );
            $notifyChannel->save();
        }

        return $eventNotifyConfig->channels;
    }

    private function disableUnselectedChannels(
        EventNotifyConfig $eventNotifyConfig,
        array $channels
    ): void {
        $eventNotifyConfig
            ->channels()
            ->whereNotIn('channel', $channels)
            ->update(['is_active' => false])
        ;
    }

    private function deactivateEventConfig(EventNotifyConfig $eventNotifyConfig): void
    {
        $eventNotifyConfig->is_active = false;
        $eventNotifyConfig->save();
        $eventNotifyConfig->channels()->update(['is_active' => false]);
    }
}
