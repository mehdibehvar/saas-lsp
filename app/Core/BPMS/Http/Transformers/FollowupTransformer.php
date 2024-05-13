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

namespace App\Core\BPMS\Http\Transformers;

use App\Core\BPMS\Entities\Followup;
use App\Http\Resources\BaseResourceTransformer;
use Illuminate\Support\Facades\Vite;

/**
 * @property Followup $resource
 */
class FollowupTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        return [
            'creator_name'         => $this->resource->creator->display_name ?? 'سیستم',
            'creator_avatar'       => $this->resource->creator->avatar_url ?? Vite::asset('resources/assets/img/7l-robot-light.png'),
            'workflow_name'        => $this->resource->task?->workflow?->name_fa ?? '',
            'task_entity_title'    => $this->resource->task?->entity_title   ?? '',
            'description'          => $this->resource->description(),
            'task_changes_log'     => $this->taskChangesLog(),
            'duplicated_request_data' => $this->duplicatedTaskData(),
            'channel'              => $this->resource->channel,
            'type'                 => $this->resource->type,
            'payload'              => $this->resource->payload,
            'success_probability'  => $this->resource->success_probability,
            'current_state'        => $this->resource->currentState,
            'created_at'           => $this->resource->created_at,
            'isEnrollment'         => false,
        ];
    }

    private function taskChangesLog(): string
    {
        if (!isset($this->resource->payload['changes'])) {
            return '';
        }
        $persianTaskMap      = $this->toPersianAttributes();
        $persianVariablesMap = $this->resource->payload['variables'] ?? [];
        $beforeUpdate        = $this->resource->payload['changes']['from'];
        $changesLog          = '';
        foreach ($this->resource->payload['changes']['to'] as $key => $changed) {
            if (null === $changed && empty($beforeUpdate[$key])) {
                continue;
            }

            if (isset($beforeUpdate[$key]) && $changed === $beforeUpdate[$key]) {
                continue;
            }

            if (isset($beforeUpdate[$key]) && \is_array($beforeUpdate[$key])) {
                foreach ($beforeUpdate[$key] as $k => $value) {
                    $name = $persianVariablesMap[str_replace('_', ' ', $k)] ?? $k;
                    $to   = $changed[$k]                                      ?? 'null';
                    $value ??= 'null';
                    if ($value === $to) {
                        continue;
                    }
                    $changesLog .= $this->changeLogToString($name, $value, $to);
                }

                continue;
            }

            if (\is_array($changed)) {
                foreach ($changed as $g => $value) {
                    if (isset($beforeUpdate[$key][$g])) {
                        continue;
                    }
                    $name = $persianVariablesMap[str_replace('_', ' ', $g)] ?? $g;
                    $value ??= 'null';
                    $changesLog .= $this->changeLogToString($name, 'null', $value);
                }

                continue;
            }

            $from = $beforeUpdate[$key]   ?? 'null';
            $to   = $changed                ?? 'null';
            $name = $persianTaskMap[$key] ?? $key;
            $changesLog .= $this->changeLogToString($name, $from, $to);
        }

        return $changesLog;
    }

    private function changeLogToString(string $key, string|float $old, string|float $new): string
    {
        return sprintf(
            "%s <span class='text-primary-70'>{$key}</span> %s <span class='text-danger-70'>{$old}</span> %s <span class='text-success-70'>{$new}</span> %s <br />",
            'مقدار',
            'از',
            'به',
            'تغییر کرد.'
        ) . PHP_EOL;
    }

    private function duplicatedTaskData()
    {
        if (empty($this->resource->payload['duplicated_request_data'])
            || !\is_array($this->resource->payload['duplicated_request_data'])
        ) {
            return '';
        }

        $persianTaskMap = $this->toPersianAttributes();
        $info           = '';
        foreach ($this->resource->payload['duplicated_request_data'] as $key => $value) {
            $persianKey = $persianTaskMap[$key] ?? $key;
            $info .= $this->dataToString($persianKey, $value);
        }

        return $info;
    }

    private function dataToString(string $key, string|float $value): string
    {
        return "<span class='text-primary-70'>{$key}</span> : <span class='text-danger-70'>{$value}</span> <br />" . PHP_EOL;
    }

    private function toPersianAttributes(): array
    {
        return [
            'full_name'          => 'نام',
            'mobile'             => 'موبایل',
            'email'              => 'ایمیل',
            'entity_title'       => 'محصول',
            'state'              => 'وضعیت',
            'owner'              => 'مسئول پیگیری',
            'next_followup_date' => 'تاریخ پیگیری بعدی',
            'priority'           => 'اولویت',
        ];
    }
}
