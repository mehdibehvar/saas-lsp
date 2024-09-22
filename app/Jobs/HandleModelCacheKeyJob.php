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
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class HandleModelCacheKeyJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        private Model $model
    ) {
        $this->onQueue('cache');
    }

    public function handle(): void
    {
        $cache    = $this->model->{$this->model->cacheFieldName} ?? [];
        $cacheKey = $this->model::$cacheKey;
        foreach (array_diff(array_keys($cacheKey), array_keys($cache)) as $key) {
            $cast        = $cacheKey[$key]['cast'];
            $cache[$key] = CacheHandlerBuilder::makeHandler(\get_class($this->model), $key)
                ->call($this->model->id, '')
                ->cast($cast)
                ->getValue()
            ;
        }

        $this->model->update(compact('cache'));
    }
}
