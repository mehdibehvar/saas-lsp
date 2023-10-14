<?php

namespace App\Modules\SalesFlow\Payment\Services;

use App\Modules\SalesFlow\Payment\Enums\PaymentSourceDevice;

class PaymentTransferObject
{
    public const FAILED = 0;
    public const SUCCESS = 1;

    public function __construct(
        private string $form,
        private int $status,
        private string $message,
        private string $action,
        private string $method,
        private array $inputs,
        private PaymentSourceDevice $device,
    ) {
    }

    public function toArray(): array
    {
        return [
            'form' => $this->form,
            'status' => $this->status,
            'message' => $this->message,
            'action' => $this->action,
            'method' => $this->method,
            'inputs' => $this->inputs,
            'device' => $this->device->value,
        ];
    }
}