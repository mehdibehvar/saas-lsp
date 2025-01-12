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

namespace App\Core\Notify\Http\Transformers\V3\Admin;

use App\Core\BPMS\Http\Transformers\V3\Admin\TaskTransformer;
use App\Core\Notify\Entities\SmsCodeConfig;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Item;

class SmsCodeTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'tasks',
        'receivedMessages',
        'smsCodes',
    ];

    public function includeTasks(SmsCodeConfig $codeConfig): Item
    {
        $tasks = $codeConfig->tasks;

        return $this->collection($tasks, new TaskTransformer($this->request), 'tasks');
    }

    public function includeReceivedMessages(SmsCodeConfig $codeConfig): Item
    {
        $receivedMessages = $codeConfig->receivedMessages;

        return $this->collection(
            $receivedMessages,
            new ReceivedSmsTransformer($this->request),
            'receivedMessages'
        );
    }

    public function includeSmsCodes(SmsCodeConfig $codeConfig): Item
    {
        $smsCodes = $codeConfig->smsCodes;

        return $this->collection(
            $smsCodes,
            new ReceivedSmsTransformer($this->request),
            'smsCodes'
        );
    }
}
