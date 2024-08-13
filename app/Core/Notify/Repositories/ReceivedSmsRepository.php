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

namespace App\Core\Notify\Repositories;

use App\Core\Notify\Entities\ReceivedSms;
use App\Repositories\BaseRepository;

class ReceivedSmsRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'id'      => '=',
        'message' => 'like',
        'sender'  => 'like',
    ];

    public function model()
    {
        return ReceivedSms::class;
    }

    public function isReceivedSmsDuplicated(ReceivedSms $receivedSms): bool
    {
        return (bool) $this
            ->newQuery()
            ->where('id', '!=', $receivedSms->id)
            ->where('code_id', '=', $receivedSms->code_id)
            ->where('sender', '=', $receivedSms->sender)
            ->first()
        ;
    }
}
