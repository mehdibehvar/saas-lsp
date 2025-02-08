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
use App\Core\Notify\Exceptions\ConfigBulkStoreException;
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
    public function execute(EventNotifyConfigCollection $dataCollection): bool
    {
        $eventNotifyConfigs = $this->preloadEventConfigs($dataCollection);
        DB::beginTransaction();

        try {
            /** @var EventNotifyConfigDTO $data */
            foreach ($dataCollection as $eventNotifyName => $data) {
                /** @var EventNotifyConfig $eventNotifyConfig */
                $eventNotifyConfig = $eventNotifyConfigs->get($eventNotifyName);
                $this->createOrUpdateEventNotifyConfig($data, $eventNotifyConfig);
            }

            DB::commit();
        } catch (\Throwable $exception) {
            DB::rollBack();
            Log::error($exception->getMessage(), compact('exception'));

            throw ConfigBulkStoreException::processFailed();
        }

        return true;
    }

    private function preloadEventConfigs(EventNotifyConfigCollection $dataCollection): Collection
    {
        return EventNotifyConfig::query()
            ->whereIn('name', array_keys($dataCollection->toArray()))
            ->get()
            ->keyBy('name')
        ;
    }

    private function createOrUpdateEventNotifyConfig(
        EventNotifyConfigDTO $configData,
        ?EventNotifyConfig $eventNotifyConfig,
    ): void {
        if (null === $eventNotifyConfig) {
            $this->configService->create($configData);

            return;
        }

        $this->configService->update($eventNotifyConfig, $configData);
    }
}
