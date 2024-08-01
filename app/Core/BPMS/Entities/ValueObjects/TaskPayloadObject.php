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

namespace App\Core\BPMS\Entities\ValueObjects;

use Illuminate\Contracts\Support\Arrayable;

class TaskPayloadObject implements Arrayable
{
    private array $additionalData = [];

    public function __construct(
        public string $source,
        public ?string $timeToCall = null,
    ) {
    }

    public function addItem(string $key, mixed $value): self
    {
        $this->additionalData[$key] = $value;

        return $this;
    }

    public function get(string $key): mixed
    {
        return $this->additionalData[$key] ?? null;
    }

    public function setSource(string $source): self
    {
        $this->source = $source;

        return $this;
    }

    public function setTimeToCall(?string $timeToCall): self
    {
        $this->timeToCall = $timeToCall;

        return $this;
    }

    public function setOtherData(array $data): self
    {
        if (isset($data['source'])) {
            unset($data['source']);
        }
        if (isset($data['timeToCall'])) {
            unset($data['timeToCall']);
        }
        if (empty($data)) {
            return $this;
        }

        foreach ($data as $key => $value) {
            $this->addItem($key, $value);
        }

        return $this;
    }

    public function toArray()
    {
        return array_merge(
            [
                'source'     => $this->source,
                'timeToCall' => $this->timeToCall,
            ],
            $this->additionalData
        );
    }
}
