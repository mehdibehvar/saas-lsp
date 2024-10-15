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

namespace App\Core\User\Entities;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Product;

/**
 * @property  int id
 * @property  UserRequestType type
 * @property  int user_id
 * @property  null|int product_id
 * @property  null|string title
 * @property  null|string description
 * @property  null|int payment_plan_id
 * @property  UserRequestStatus status
 * @property  null|int rate
 * @property  null|string response
 * @property  int responded_by
 * @property  Carbon responded_at
 * @property  Carbon expires_at
 * @property  Carbon updated_at
 * @property  Carbon created_at
 *
 * relations
 * @property  User user
 * @property  null|User responder
 * @property  null|\Product product
 * @property  null|PaymentPlan paymentPlan
 */
class UserRequest extends BaseModel
{
    use HasFactory;

    protected $dates = ['expired_at', 'responded_at'];

    protected $casts = [
        'type'   => UserRequestType::class,
        'status' => UserRequestStatus::class,
    ];

    public static function getPendingRequests()
    {
        return self::where('status', UserRequestStatus::PENDING)->latest('created_at')->get();
    }

    public static function getNotPendingRequests()
    {
        return self::where('status', '!=', UserRequestStatus::PENDING)->latest('created_at')->get();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'ID');
    }

    public function responder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responded_by', 'ID');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(\Product::class, 'product_id', 'ID');
    }

    public function paymentPlan(): BelongsTo
    {
        return $this->belongsTo(PaymentPlan::class, 'payment_plan_id', 'ID');
    }

    public static function new(UserRequestType $type, User $user, ?string $title = null, ?string $description = null): self
    {
        $userRequest       = new self();
        $userRequest->type = $type;
        $userRequest->user()->associate($user);
        $userRequest->title       = $title;
        $userRequest->description = $description;
        $userRequest->status      = UserRequestStatus::PENDING;

        return $userRequest;
    }

    public function setProduct(\Product $product): self
    {
        $this->product_id = $product->id ?? null;

        return $this;
    }

    public function setPaymentPlan(int $plan_id, Carbon $expire_date): self
    {
        $this->payment_plan_id = $plan_id;
        $this->expires_at      = $expire_date;

        return $this;
    }

    public function markAsAccepted(User $responder, ?string $response = null): self
    {
        $this->status       = UserRequestStatus::ACCEPTED;
        $this->response     = $response;
        $this->responded_at = Carbon::now();
        $this->responder()->associate($responder);
        $this->causes('user_request.accepted', $this);

        return $this;
    }

    public function markAsRejected(User $responder, ?string $response = null): self
    {
        if ($this->status->is(UserRequestStatus::PENDING)) {
            $this->response     = $response;
            $this->status       = UserRequestStatus::REJECTED;
            $this->responded_at = Carbon::now();
            $this->responder()->associate($responder);
            $this->causes('user_request.rejected', $this);
        }

        return $this;
    }

    public function isPending(): bool
    {
        return $this->status->is(UserRequestStatus::PENDING);
    }

    public function isRejected(): bool
    {
        return $this->status->is(UserRequestStatus::REJECTED);
    }

    public function isAccepted(): bool
    {
        return $this->status->is(UserRequestStatus::ACCEPTED);
    }

    protected static function newFactory(): void
    {
    }
}
