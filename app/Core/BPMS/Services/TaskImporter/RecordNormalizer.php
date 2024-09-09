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

namespace App\Core\BPMS\Services\TaskImporter;

use App\Core\General\Utilities\StringUtility;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Support\Carbon;

class RecordNormalizer
{
    public function normalize(array $record): array
    {
        $record = $this->normalizeEmptyValues($record);
        $record = $this->normalizeNumerics($record);
        $record = $this->normalizePayload($record);
        $record = $this->normalizeMobile($record, 'mobile');
        $record = $this->normalizeMobile($record, 'owner_mobile');

        return $this->normalizeDates($record);
    }

    private function normalizeEmptyValues(array $record): array
    {
        foreach ($record as $key => $value) {
            if ('NULL' === $value || empty($value)) {
                $record[$key] = null;
            }
        }

        return $record;
    }

    private function normalizeNumerics(array $record): array
    {
        foreach ($record as $key => $value) {
            if (StringUtility::checkValidNumeric($value)) {
                $record[$key] = (int) $value;
            }
        }

        return $record;
    }

    private function normalizePayload(array $record): array
    {
        if (isset($record['variable_values']) && \is_string($record['variable_values'])) {
            $record['variable_values'] = $this->normalizeJson($record['variable_values']);
        }

        if (isset($record['payload']) && \is_string($record['payload'])) {
            $record['payload'] = $this->normalizeJson($record['payload']);
        }

        return $record;
    }

    private function normalizeMobile(
        array $record,
        string $mobileKey,
    ): array {
        if (!empty($record[$mobileKey])) {
            $record[$mobileKey] = StringUtility::transformMobile(
                (string) $record[$mobileKey]
            );
        }

        return $record;
    }

    private function normalizeDates(array $record): array
    {
        $dateFields = [
            'last_followup_date',
            'next_followup_date',
            'finalized_at',
            'created_at',
            'updated_at',
        ];

        foreach ($dateFields as $field) {
            if (!isset($record[$field])) {
                continue;
            }

            try {
                $record[$field] = Carbon::parse($record[$field]);
            } catch (InvalidFormatException $exception) {
                $record[$field] = null;
            }
        }

        return $record;
    }

    private function normalizeJson(array|string $json): array|string
    {
        if (\is_array($json)) {
            return $json;
        }

        try {
            return json_decode($json, true);
        } catch (\Throwable $exception) {
            return $json;
        }
    }
}
