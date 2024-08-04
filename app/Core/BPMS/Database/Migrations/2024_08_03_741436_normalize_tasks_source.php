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
use App\Core\BPMS\Mappers\SourceMapper;
use App\Core\BPMS\Repositories\SourceEntityRepository;
use App\Core\BPMS\Services\StoreSource;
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

    public function getSource(
        object $item,
        ?string $title,
        ?string $entityType,
        $entityId,
    ): ?Source {
        $source = resolve(StoreSource::class)
            ->execute(SourceMapper::createDTO(title: $title))
        ;
        if (null === $entityType || null === $entityId) {
            return $source;
        }

        resolve(SourceEntityRepository::class)
            ->firstOrCreate(
                new SourceEntityDTO(
                    taskId    : $item->id,
                    entityType: $entityType,
                    entityId  : (int) $entityId
                )
            )
        ;

        return $source;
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
        list($entityType, $entityId) = SourceReader::extractEntity($source);

        if ('cart' === $entityType) {
            $entityType = (new Cart())->getMorphClass();
        }
        $title  = $this->getTitle($source);
        $source = $this->getSource(
            item      : $item,
            title     : $title,
            entityType: $entityType,
            entityId  : $entityId,
        );

        $this->updateTask($item, $payload, $source?->id);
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
};
