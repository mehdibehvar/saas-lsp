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

namespace App\Services\Cache;

use Illuminate\Support\Facades\Log;

class CacheUpdater
{
    public function updateCaches(array $updatedModels): void
    {
        foreach ($updatedModels as $modelKey => $values) {
            try {
                list($entityNamespace, $entityId) = explode(',', $modelKey);
                $this->update($entityNamespace, (int) $entityId, $values);
            } catch (\Exception $e) {
                Log::error("Failed to update cache for model {$modelKey}. Error: " . $e->getMessage());
            }
        }
    }

    private function update(string $entityNamespace, int $entityId, mixed $values): void
    {
        $model = $entityNamespace::withoutEvents(static fn () => (new $entityNamespace())->find($entityId));

        if ($model) {
            $cacheKeys = array_column($model::$cacheKey, 'key');
            $filedName = $model->cacheFieldName;

            $value = $this->sanitizeData($cacheKeys, $model->{$filedName} ?? [], $values);

            $model->update([
                $filedName => $value,
            ]);
        }
    }

    private function sanitizeData(array $cacheKeys, array $defaultValue, array $value): array
    {
        $value = array_merge($defaultValue, $value);

        return array_filter($value, static fn ($key) => \in_array($key, $cacheKeys, true), ARRAY_FILTER_USE_KEY);
    }
}
