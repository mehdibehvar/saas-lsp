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

namespace App\Modules\SalesFlow\Payment\Entities;

use App\Core\BPMS\Entities\Task;
use App\Core\Comment\Entities\Comment;
use App\Models\BaseModel;
use App\Modules\Accounting\Entities\AccountingDocument;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Payment\Database\Factories\PaymentFactory;
use App\Modules\SalesFlow\Payment\Enums\PaymentErrorCode;
use App\Modules\SalesFlow\Payment\Enums\PaymentSourceDevice;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use App\Modules\SalesFlow\Payment\Services\PayFlow\PayHasher;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection;

/**
 * @property int                 $id
 * @property int                 $cart_id
 * @property int                 $gateway_id
 * @property int                 $transaction_id
 * @property int                 $amount
 * @property string              $params
 * @property string              $card_number
 * @property string              $ref_id
 * @property array               $error_messages
 * @property array               $gateway_responses
 * @property string              $error_code
 * @property PaymentStatus       $status
 * @property PaymentSourceDevice $source_device
 * @property string              $description
 * @property int                 $verified_by
 * @property int                 $try_count
 * @property string              $ip
 * @property string              $redirect_url
 * @property string              $is_installment
 * @property Carbon              $due_date
 * @property Carbon              $verified_at
 * @property Carbon              $created_at
 * @property Carbon              $updated_at
 *
 * Accessors
 * @property int     $document_record_count
 * @property ?string $payment_link
 *
 * Relations
 * @property Cart                           $cart
 * @property Gateway                        $gateway
 * @property Collection<AccountingDocument> $documents
 * @property Collection<Task>               $tasks
 * @property Collection<Comment>            $comments
 */
class Payment extends BaseModel
{
    use HasFactory;

    protected $table = 'salesflow_payments';

    protected $guarded = ['id'];

    protected $casts = [
        'status'            => PaymentStatus::class,
        'source_device'     => PaymentSourceDevice::class,
        'error_code'        => PaymentErrorCode::class,
        'params'            => 'array',
        'gateway_responses' => 'array',
        'error_messages'    => 'array',
        'is_installment'    => 'boolean',
    ];

    protected $dates = ['verified_at', 'due_date'];

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class, 'cart_id');
    }

    public function gateway(): BelongsTo
    {
        return $this->belongsTo(Gateway::class, 'gateway_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(AccountingDocument::class, 'payment_id');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'payment_id');
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'entity');
    }

    public function documentRecordCount(): Attribute
    {
        return Attribute::make(
            get: function (): int {
                if ($this->documents->isEmpty()) {
                    return 0;
                }

                $records = 0;
                foreach ($this->documents as $document) {
                    $records += $document->records->count();
                }

                return $records;
            },
        );
    }

    public function paymentLink(): Attribute
    {
        return Attribute::make(
            get: function (): ?string {
                if (PaymentStatus::UNPAID !== $this->status) {
                    return null;
                }

                return route(
                    'payment.pay',
                    [
                        'payment' => $this->id,
                        'hash'    => resolve(PayHasher::class)->makeHash($this),
                    ]
                );

                /*$link = route(
                    'payment.pay',
                    [
                        'payment' => $this->id,
                        'hash'    => resolve(PayHasher::class)->makeHash($this),
                    ]
                );

                return str_replace(
                    'http://host.docker.internal',
                    config('app.url'),
                    $link
                );*/
            },
        );
    }

    protected function asJson($value): string
    {
        // for better cast error_messages
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }

    protected static function newFactory(): PaymentFactory
    {
        return PaymentFactory::new();
    }
}
