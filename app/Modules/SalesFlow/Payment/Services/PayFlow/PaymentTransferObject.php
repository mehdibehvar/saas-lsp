<?php

namespace App\Modules\SalesFlow\Payment\Services\PayFlow;

use App\Modules\SalesFlow\Payment\Enums\PaymentSourceDevice;

class PaymentTransferObject
{
    public const FAILED = 0;
    public const SUCCESS = 1;

    private string $form = 'callback';
    private string $method = 'GET';

    public function __construct(
        private string $action,
        private int $status,
        private string $message,
        private PaymentSourceDevice $device,
        private ?array $inputs = null,
    ) {
        $this->inputs = $this->inputs ?? ['status' => $this->status];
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

    public function setForm(string $form): self
    {
        $this->form = $form;

        return $this;
    }

    public function setMethod(string $method): self
    {
        $this->method = $method;

        return $this;
    }
}
