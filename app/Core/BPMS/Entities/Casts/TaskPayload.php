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

namespace App\Core\BPMS\Entities\Casts;

use App\Core\BPMS\Entities\ValueObjects\TaskPayloadObject;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class TaskPayload implements CastsAttributes
{
    public function get($model, string $key, $value, array $attributes): TaskPayloadObject
    {
        if (empty($value)) {
            return new TaskPayloadObject('ثبت دستی');
        }
        $payload       = json_decode($value, true);
        $payloadObject = new TaskPayloadObject(
            $payload['source']     ?? 'ثبت دستی',
            $payload['timeToCall'] ?? null
        );

        return $payloadObject->setOtherData($payload);
    }

    public function set($model, string $key, $value, array $attributes): ?string
    {
        if (!$value instanceof TaskPayloadObject) {
            throw new \InvalidArgumentException('The value passed is invalid');
        }

        $arrayVal = array_filter($value->toArray());

        if (empty($arrayVal)) {
            return null;
        }

        return json_encode($arrayVal, JSON_UNESCAPED_UNICODE);
    }
}
