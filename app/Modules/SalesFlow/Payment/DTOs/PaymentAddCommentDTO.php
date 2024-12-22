<?php

namespace App\Modules\SalesFlow\Payment\DTOs;

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Payment\Entities\Payment;

class PaymentAddCommentDTO
{
    public User $currentUser;
    public Payment $payment;
    public string $comment;
    public string $ip;
    public ?string $uniqueId = null;

    public function __construct(User $currentUser, Payment $payment, string $comment, string $ip)
    {
        $this->currentUser = $currentUser;
        $this->payment = $payment;
        $this->comment = $comment;
        $this->ip = $ip;
    }
}