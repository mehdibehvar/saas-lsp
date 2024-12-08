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

namespace App\Modules\CMS\Services;

use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Modules\CMS\DTOs\SeriesDTO;
use App\Modules\CMS\Entities\Series;
use App\Modules\CMS\Mappers\SeriesMapper;
use Illuminate\Contracts\Events\Dispatcher;

class CreateSeries
{
    private static array $eventHandlers;

    public function __construct(
        private readonly Dispatcher $dispatcher,
        private readonly MediaService $mediaService
    ) {
    }

    public static function addEventHandler(\Closure $eventHandler): void
    {
        self::$eventHandlers[] = $eventHandler;
    }

    public function execute(SeriesDTO $seriesData): Series
    {
        $series = SeriesMapper::entityMap(new Series(), $seriesData);
        $series->save();

        if ($seriesData->uniqueId) {
            $this->mediaService->assignToModel(new AssignMediaToModelDTO(
                uniqueId: $seriesData->uniqueId,
                entityId: $series->id,
                entityType: $series->getMorphClass(),
            ));
        }


        foreach (self::$eventHandlers as $eventHandler) {
            $this->dispatcher->dispatch(
                $eventHandler($series, $seriesData)
            );
        }

        return $series;
    }
}
