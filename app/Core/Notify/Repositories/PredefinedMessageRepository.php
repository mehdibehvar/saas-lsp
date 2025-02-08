<?php

namespace App\Core\Notify\Repositories;

use App\Core\Notify\Entities\PredefinedMessage;
use App\Repositories\BaseRepository;

class PredefinedMessageRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'id' => '=',
        'title' => 'like',
        'body' => 'like',
    ];

    public function model()
    {
        return PredefinedMessage::class;
    }
}
