<?php

declare(strict_types=1);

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

namespace BPM\Database\Migrations;

use App\Core\BPMS\DTOs\SourceEntityDTO;
use App\Core\BPMS\Entities\Source;
use App\Core\BPMS\Entities\SourceEntity;
use App\Core\BPMS\Mappers\SourceMapper;
use App\Core\BPMS\Utilities\SourceReader;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration {
    public function up(): void
    {
        DB::table('bpms_tasks')
            ->where('payload', 'like', '%source%')
            ->select(['id', 'payload'])
            ->chunkById(
                100,
                function ($dataItem): void {
                    foreach ($dataItem as $item) {
                        $this->handleItem($item);
                    }
                }
            )
        ;
    }

    public function down(): void
    {
    }

    public function getSourceId(
        object $item,
        ?string $title,
        ?string $entityType,
        $entityId,
    ): ?int {
        $sourceId = $this->firstOrCreateSource($title);
        if (null === $entityType || null === $entityId) {
            return $sourceId;
        }
        $sourceRelationData = new SourceEntityDTO(
            taskId    : $item->id,
            entityType: $entityType,
            entityId  : (int) $entityId
        );
        $sourceRelationTable = (new SourceEntity())->getTable();
        DB::table($sourceRelationTable)
            ->updateOrInsert($sourceRelationData->toArray())
        ;

        return $sourceId;
    }

    private function handleItem(mixed $item): void
    {
        $payload = json_decode($item->payload, true);
        $source  = $payload['source'] ?? null;
        unset($payload['source']);

        if (null === $source) {
            $this->updateTask($item, $payload);

            return;
        }
        [$entityType, $entityId] = SourceReader::extractEntity($source);

        if ('cart' === $entityType) {
            $entityType = (new Cart())->getMorphClass();
        }
        $title  = $this->getTitle($source);
        $sourceId = $this->getSourceId(
            item      : $item,
            title     : $title,
            entityType: $entityType,
            entityId  : $entityId,
        );

        $this->updateTask($item, $payload, $sourceId);
    }

    private function updateTask(object $item, array $payload, ?int $sourceId = null): void
    {
        DB::table('bpms_tasks')
            ->where('id', '=', $item->id)
            ->update(
                [
                    'source_id' => $sourceId,
                    'payload'   => json_encode($payload, JSON_UNESCAPED_UNICODE),
                ]
            )
        ;
    }

    private function getTitle(mixed $source): ?string
    {
        $title = SourceReader::extractTitle($source);
        if ('ایجاد انبوه از پنل' === $title) {
            $title = 'ورودی اکسل';
        }
        if (\in_array($title, ['فرم مشاوره محصولات آموزشی', 'فرم مشاوره', 'ثبت نام دوره'], true)) {
            $title = 'فرم فرآیند در سایت';
        }

        return $title;
    }

    private function firstOrCreateSource(?string $title): ?int
    {
        if (null === $title) {
            return null;
        }
        $sourceData = SourceMapper::createDTO(title: $title);
        $source = (new Source())->getTable();
        $sourceId = DB::table($source)
            ->where('title', '=', $sourceData->title)
            ->first(['id'])
            ?->id
        ;
        if (null === $sourceId) {
            $sourceId = DB::table($source)
                ->insertGetId($sourceData->toArray())
            ;
        }

        return $sourceId;
    }
};
