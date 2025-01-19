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

use App\Core\General\Services\BusinessEvent\EventFetcher;
use App\Core\Notify\DTOs\EventNotifyConfigDTO;
use App\Core\Notify\DTOs\NotifyContent;
use App\Core\Notify\Entities\EventNotifyConfig;
use App\Core\Notify\Exceptions\ConfigBulkStoreException;
use App\Core\Notify\Mappers\EventNotifyConfigMapper;
use App\Core\Notify\Mappers\NotifyContentMapper;
use App\Core\Platform\Event\Entities\Event;
use App\Core\User\Entities\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EventNotifyConfigBulkStoreService
{
    public function __construct(
        private readonly EventNotifyConfigService $configService
    ) {
    }

    /**
     * @throws ConfigBulkStoreException
     */
    public function execute(array $notifyConfigsData, User $actor): bool
    {
        $eventNotifyConfigs = $this->preloadEventConfigs($notifyConfigsData);
        $events             = $this->preloadEvents($notifyConfigsData);

        DB::beginTransaction();

        try {
            foreach ($notifyConfigsData as $eventNotifyName => $data) {
                /** @var EventNotifyConfig $eventNotifyConfig */
                $eventNotifyConfig = $eventNotifyConfigs->get($eventNotifyName);
                $event             = $events->get($data['event']);

                if (!EventFetcher::isValid($event)) {
                    continue;
                }

                if ($this->shouldDeactivateEventConfig($eventNotifyConfig, $data['channels'])) {
                    $this->deactivateEventConfig($eventNotifyConfig);

                    continue;
                }

                $this->disableUnselectedChannels($eventNotifyConfig, $data['channels']);

                $content    = NotifyContentMapper::fromRequest($data);
                $configData = EventNotifyConfigMapper::requestMap(
                    request: $data,
                    creator: $actor,
                    event: $event,
                    name: $eventNotifyName
                );

                $this->createOrUpdateEventNotifyConfig(
                    $eventNotifyConfig,
                    $configData,
                    $content
                );
            }

            DB::commit();
        } catch (\Throwable $exception) {
            DB::rollBack();
            Log::error($exception->getMessage(), compact('exception'));

            throw ConfigBulkStoreException::processFailed();
        }

        return true;
    }

    private function preloadEventConfigs(array $notifyConfigsData): Collection
    {
        return EventNotifyConfig::query()
            ->whereIn('name', array_keys($notifyConfigsData))
            ->get()
            ->keyBy('name')
        ;
    }

    private function extractAllEventIds(array $notifyConfigsData): array
    {
        return collect($notifyConfigsData)
            ->pluck('event')
            ->filter()
            ->unique()
            ->toArray()
        ;
    }

    private function preloadEvents(array $notifyConfigsData): Collection
    {
        return Event::query()
            ->whereIn('id', $this->extractAllEventIds($notifyConfigsData))
            ->get()
            ->keyBy('id')
        ;
    }

    private function deactivateEventConfig(EventNotifyConfig $eventNotifyConfig): void
    {
        $eventNotifyConfig->is_active = false;
        $eventNotifyConfig->save();
        $eventNotifyConfig->channels()->delete();
    }

    private function shouldDeactivateEventConfig(
        ?EventNotifyConfig $eventNotifyConfig,
        array $channels
    ): bool {
        if (null === $eventNotifyConfig) {
            return false;
        }

        return empty($channels);
    }

    private function createOrUpdateEventNotifyConfig(
        ?EventNotifyConfig $eventNotifyConfig,
        EventNotifyConfigDTO $configData,
        NotifyContent $content
    ): void {
        if (null === $eventNotifyConfig) {
            $this->configService->create($configData, $content);

            return;
        }

        $this->configService->update(
            $eventNotifyConfig,
            $configData,
            $content
        );
    }

    private function disableUnselectedChannels(
        ?EventNotifyConfig $eventNotifyConfig,
        array $channels
    ): void {
        $eventNotifyConfig
            ?->channels()
            ->whereNotIn('channel', $channels)
            ->delete();
    }
}
