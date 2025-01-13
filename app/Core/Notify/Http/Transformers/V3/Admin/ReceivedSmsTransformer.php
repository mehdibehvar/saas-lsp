<?php

namespace App\Core\Notify\Http\Transformers\V3\Admin;

use App\Core\Notify\Entities\ReceivedSms;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Item;

class ReceivedSmsTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'codeConfig',
    ];

    public function includeCodeConfig(ReceivedSms $receivedSms): Item
    {
        $config = $receivedSms->codeConfig;

        return $this->item($config, new SmsCodeTransformer($this->request), 'codeConfig');
    }
}
