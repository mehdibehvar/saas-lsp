<?php

namespace App\Core\Notify\Services\EventNotifyConfig;

use App\Core\Notify\DTOs\EventNotifyConfigDTO;
use App\Core\Notify\DTOs\NotifyContent;
use App\Core\Notify\Entities\EventNotifyConfig;
use App\Core\Notify\Entities\EventNotifyConfigChannel;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Mappers\EventNotifyConfigChannelMapper;
use App\Core\Notify\Mappers\EventNotifyConfigMapper;

class EventNotifyConfigService
{
    public function create(
        EventNotifyConfigDTO $notificationData,
        NotifyContent        $content,
    ): EventNotifyConfig {
        $eventNotifyConfig = EventNotifyConfigMapper::entityMap(
            new EventNotifyConfig(),
            $notificationData
        );
        $eventNotifyConfig->save();

        foreach ($content->getChannels() as $channel) {
            $notifyChannel = EventNotifyConfigChannelMapper::entityMap(
                eventNotifyConfig: $eventNotifyConfig,
                notifyConfigChannel: new EventNotifyConfigChannel(),
                content: $content,
                channel: $channel
            );
            $notifyChannel->save();
        }

        return $eventNotifyConfig;
    }

    public function update(
        EventNotifyConfig    $eventNotifyConfig,
        EventNotifyConfigDTO $eventNotifyConfigData,
        NotifyContent        $content,
    ): EventNotifyConfig {
        $eventNotifyConfig = EventNotifyConfigMapper::entityMap($eventNotifyConfig, $eventNotifyConfigData);
        $eventNotifyConfig->save();

        foreach ($content->getChannels() as $channel) {
            $channel = NotificationChannel::from($channel);
            $notifyChannel = EventNotifyConfigChannelMapper::entityMap(
                eventNotifyConfig:   $eventNotifyConfig,
                notifyConfigChannel: $this->findNotifyConfigChannel($eventNotifyConfig, $channel),
                content:             $content,
                channel:             $channel
            );
            $notifyChannel->save();
        }

        return $eventNotifyConfig;
    }

    private function findNotifyConfigChannel(
        EventNotifyConfig $eventNotifyConfig,
        mixed $channel
    ): ?EventNotifyConfigChannel {
        return $eventNotifyConfig
            ->channels
            ->where('channel', '=', $channel)
            ->first() ?? new EventNotifyConfigChannel();
    }
}
