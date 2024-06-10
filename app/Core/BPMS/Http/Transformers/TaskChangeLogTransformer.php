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

namespace App\Core\BPMS\Http\Transformers;

use App\Core\BPMS\Entities\ValueObjects\FollowupPayloadObject;
use App\Http\Resources\BaseResourceTransformer;

/**
 * @property FollowupPayloadObject $resource
 */
class TaskChangeLogTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        if (empty($this->resource->changes)) {
            return [];
        }

        $persianTaskMap      = trans('bpms::task-attributes');
        $persianVariablesMap = $this->resource->variables ?? [];
        $beforeUpdate        = $this->resource->changes['from'];
        $changesLogs         = [];

        foreach ($this->resource->changes['to'] as $key => $changed) {
            if ($this->shouldSkipChange($beforeUpdate, $key, $changed)) {
                continue;
            }

            if (isset($beforeUpdate[$key]) && \is_array($beforeUpdate[$key])) {
                $changesLogs = array_merge(
                    $changesLogs,
                    $this->processArrayChange($beforeUpdate[$key], $changed, $persianVariablesMap)
                );

                continue;
            }

            if (\is_array($changed)) {
                $changesLogs = array_merge(
                    $changesLogs,
                    $this->processNewArrayChange($beforeUpdate[$key] ?? [], $changed, $persianVariablesMap)
                );

                continue;
            }

            $changesLogs[] = $this->processSimpleChange($persianTaskMap, $beforeUpdate, $key, $changed);
        }

        return $changesLogs;
    }

    private function shouldSkipChange(array $beforeUpdate, string $key, $changed): bool
    {
        return (null === $changed && empty($beforeUpdate[$key]))
            || (isset($beforeUpdate[$key]) && $changed === $beforeUpdate[$key]);
    }

    private function processArrayChange(
        array $beforeUpdateArray,
        array $changedArray,
        array $persianVariablesMap
    ): array {
        $changesLogs = [];
        foreach ($beforeUpdateArray as $k => $value) {
            $name = $persianVariablesMap[str_replace('_', ' ', $k)] ?? $k;
            $to   = $changedArray[$k]                                 ?? 'null';
            $value ??= 'null';
            if ($value !== $to) {
                $changesLogs[] = [
                    'key'       => $name,
                    'old_value' => $value,
                    'new_value' => $to,
                ];
            }
        }

        return $changesLogs;
    }

    private function processNewArrayChange(
        array $beforeUpdateArray,
        array $changedArray,
        array $persianVariablesMap
    ): array {
        $changesLogs = [];
        foreach ($changedArray as $g => $value) {
            if (isset($beforeUpdateArray[$g])) {
                continue;
            }

            $name = $persianVariablesMap[str_replace('_', ' ', $g)] ?? $g;
            $value ??= 'null';
            $changesLogs[] = [
                'key'       => $name,
                'old_value' => 'null',
                'new_value' => $value,
            ];
        }

        return $changesLogs;
    }

    private function processSimpleChange(
        array $persianTaskMap,
        array $beforeUpdate,
        string $key,
        $changed
    ): array {
        return [
            'key'       => $persianTaskMap[$key]     ?? $key,
            'old_value' => $beforeUpdate[$key] ?? 'null',
            'new_value' => $changed            ?? 'null',
        ];
    }
}
