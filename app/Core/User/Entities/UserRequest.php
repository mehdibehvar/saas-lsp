<?php

namespace App\Core\User\Entities;

use Product;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;

/**
 * @property-read  int id
 * @property-read  UserRequestType type
 * @property-read  int user_id
 * @property-read  int|null product_id
 * @property-read  string|null title
 * @property-read  string|null description
 * @property-read  int|null payment_plan_id
 * @property-read  UserRequestStatus status
 * @property-read  int|null rate
 * @property-read  string|null response
 * @property-read  int responded_by
 * @property-read  Carbon responded_at
 * @property-read  Carbon expires_at
 * @property-read  Carbon updated_at
 * @property-read  Carbon created_at
 *
 * relations
 * @property-read  User user
 * @property-read  User|null responder
 * @property-read  Product|null product
 * @property-read  PaymentPlan|null paymentPlan
 */
class UserRequest extends Model
{
    use HasFactory;
    use EntityHasMetadataTrait;

    protected $dates = ['expired_at', 'responded_at'];

    protected $casts = [
        'type' => UserRequestType::class,
        'status' => UserRequestStatus::class,
    ];

    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('User request', 'درخواست کاربر');
	}

    protected static function newFactory()
    {
    }

    public static function getPendingRequests()
    {
        return UserRequest::where('status', UserRequestStatus::PENDING)->latest('created_at')->get();
    }

    public static function getNotPendingRequests()
    {
        return UserRequest::where('status', '!=', UserRequestStatus::PENDING)->latest('created_at')->get();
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
        return $this->belongsTo(Product::class, 'product_id', 'ID');
    }

    public function paymentPlan(): BelongsTo
    {
        return $this->belongsTo(PaymentPlan::class, 'payment_plan_id', 'ID');
    }

    public static function new(UserRequestType $type, User $user, string $title = null, string $description = null): UserRequest
    {
        $userRequest = new self;
        $userRequest->type = $type;
        $userRequest->user()->associate($user);
        $userRequest->title = $title;
        $userRequest->description = $description;
        $userRequest->status = UserRequestStatus::PENDING;

        return $userRequest;
    }

    public function setProduct(Product $product): self
    {
        $this->product_id = $product->id ?? null;

        return $this;
    }

    public function setPaymentPlan(int $plan_id, Carbon $expire_date): self
    {
        $this->payment_plan_id = $plan_id;
        $this->expires_at = $expire_date;

        return $this;
    }

    public function markAsAccepted(User $responder, string $response = null): self
    {
        $this->status = UserRequestStatus::ACCEPTED;
        $this->response = $response;
        $this->responded_at = Carbon::now();
        $this->responder()->associate($responder);
        $this->causes('user_request.accepted', $this);

        return $this;
    }

    public function markAsRejected(User $responder, string $response = null): self
    {
        if ($this->status->is(UserRequestStatus::PENDING)) {
            $this->response = $response;
            $this->status = UserRequestStatus::REJECTED;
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
}
