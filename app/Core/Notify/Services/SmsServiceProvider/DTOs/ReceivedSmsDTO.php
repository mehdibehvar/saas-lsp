<?php

namespace App\Core\Notify\Services\SmsServiceProvider\DTOs;

use App\Core\General\Utilities\StringUtility;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Carbon;

class ReceivedSmsDTO implements Arrayable
{
    public Carbon $receivedAt;

    public function __construct(
        public string $message,
        public string $sender,
        public string $receptor,
        float|string $date,
    ) {
        $this->sender = StringUtility::transformMobile($this->sender);
        $this->receivedAt = Carbon::createFromTimestamp($date);
    }

    public function toArray(): array
    {
        return [
            'message'     => $this->message,
            'sender'      => $this->sender,
            'received_at' => $this->receivedAt,
            'receptor'    => $this->receptor ?? '',
        ];
    }
}
