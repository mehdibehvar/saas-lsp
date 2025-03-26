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
use Hekmatinasser\Verta\Facades\Verta;
use Illuminate\Support\Carbon;

class RecordNormalizer
{
    /**
     * @throws InvalidFormatException
     */
    public function normalize(array $record): array
    {
        $record = $this->normalizeEmptyValues($record);
        $record = $this->normalizeNumerics($record);
        $record = $this->normalizePayload($record);
        $record = $this->normalizeMobile($record, 'mobile');
        $record = $this->normalizeMobile($record, 'owner_mobile');
        $record = $this->normalizeNextFollowupDate($record);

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

    /**
     * @throws InvalidFormatException
     */
    private function normalizeNextFollowupDate(array $record): array
    {
        if (empty($record['next_followup_date']) && empty($record['next_followup_hour'])) {
            unset($record['next_followup_date'], $record['next_followup_hour']);
            return $record;
        }

        $date = $this->getNextFollowupDate($record);
        $hour = !empty($record['next_followup_hour']) ? $record['next_followup_hour'] : 12;
        if (! is_numeric($hour)) {
            throw new InvalidFormatException();
        }
        $record['next_followup_date'] = $date->setTime($hour, 0, 0);
        unset($record['next_followup_hour']);

        return $record;
    }

    private function getNextFollowupDate(array $record): Carbon
    {
        if (empty($record['next_followup_date'])) {
            return Carbon::today();
        }

        if ($record['next_followup_date'] instanceof Carbon) {
            return $record['next_followup_date'];
        }

        try {
            if ($record['next_followup_date'] instanceof \DateTimeInterface) {
                throw new InvalidFormatException();
            }

            if (is_string($record['next_followup_date'])) {
                return Verta::parse($record['next_followup_date'])->toCarbon();
            }
        } catch (\Throwable $exception) {
            throw new InvalidFormatException();
        }

        throw new InvalidFormatException();
    }
}
