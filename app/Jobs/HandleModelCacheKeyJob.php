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

namespace App\Jobs;

use App\Services\Cache\CacheHandlerBuilder;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;

class HandleModelCacheKeyJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;

    private string $modelNamespace;
    private int $modelId;
    private array $cache;

    public function __construct(
        Model $model
    ) {
        $this->modelNamespace = get_class($model);
        $this->modelId = $model->id;
        $this->cache = $model->cache ?? [];
        $this->onQueue('cache');
    }

    public function handle(): void
    {
        $cache    = $this->cache ?? [];
        $cacheKey = $this->modelNamespace::$cacheKey;
        foreach ($cacheKey as $key => $item) {
            $cast        = $item['cast'];
            $cache[$key] = CacheHandlerBuilder::makeHandler($this->modelNamespace, $key)
                ->call($this->modelId, '')
                ->cast($cast)
                ->getValue()
            ;
        }

        $this->modelNamespace::query()->where('id', $this->modelId)->update(compact('cache'));
    }

    public function uniqueId()
    {
        return $this->modelNamespace.'-'.$this->modelId;
    }
}
