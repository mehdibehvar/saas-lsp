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

namespace App\Services;

use App\Core\General\Utilities\StringUtility;
use App\Core\User\Entities\User;
use Illuminate\Support\Carbon;

class RecordNormalizer
{
    public function normalize(array $record): array
    {
        $record = $this->normalizeEmptyValues($record);
        $record = $this->normalizeNumerics($record);
        $record = $this->normalizePayloads($record);
        $record = $this->normalizeMobileAndEmail($record);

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

    private function normalizePayloads(array $record): array
    {
        if (isset($record['variable_values']) && \is_string($record['variable_values'])) {
            $record['variable_values'] = json_decode($record['variable_values'], true);
        }

        if (isset($record['payload']) && \is_string($record['payload'])) {
            $record['payload'] = json_decode($record['payload'], true);
        }

        return $record;
    }

    private function normalizeMobileAndEmail(array $record): array
    {
        $this->normalizeMobile($record, 'mobile', 'user_id');
        $this->normalizeMobile($record, 'owner_mobile', 'owner_id');
        $this->normalizeEmail($record, 'email', 'user_id');
        $this->normalizeEmail($record, 'owner_email', 'owner_id');

        return $record;
    }

    private function normalizeMobile(array &$record, string $mobileKey, string $userIdKey): void
    {
        if (isset($record[$mobileKey])) {
            $record[$mobileKey] = StringUtility::transformMobile((string) $record[$mobileKey]);
            if (empty($record[$userIdKey])) {
                $record[$userIdKey] = User::query()
                    ->where('mobile', $record[$mobileKey])
                    ->first(['id'])
                    ?->id
                ;
            }
        }
    }

    private function normalizeEmail(array &$record, string $emailKey, string $userIdKey): void
    {
        if (isset($record[$emailKey]) && empty($record[$userIdKey])) {
            $record[$userIdKey] = User::query()
                ->where('email', $record[$emailKey])
                ->first(['id'])
                ?->id
            ;
        }
    }

    private function normalizeDates(array $record): array
    {
        $dateFields = ['last_followup_date', 'next_followup_date', 'finalized_at', 'created_at', 'updated_at'];
        foreach ($dateFields as $field) {
            if (isset($record[$field])) {
                $record[$field] = Carbon::parse($record[$field]);
            }
        }

        return $record;
    }
}
