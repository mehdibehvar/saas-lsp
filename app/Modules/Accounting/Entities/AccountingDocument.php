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

namespace App\Modules\Accounting\Entities;

use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Modules\Accounting\Enums\DocumentType;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int          $id
 * @property int          $doc_id
 * @property int          $parent_id
 * @property int          $payment_id
 * @property int          $user_id
 * @property int          $created_by
 * @property int          $sum_amount
 * @property bool         $is_temporary
 * @property int          $entity_id
 * @property string       $entity_type
 * @property DocumentType $type
 * @property string       $description1
 * @property string       $description2
 * @property Carbon       $paid_at
 * @property Carbon       $deleted_at
 * @property Carbon       $created_at
 * @property Carbon       $updated_at
 *
 * Accessors
 * @property float $sum_debtor_amount_records
 * @property float $sum_creditor_amount_records
 *
 * Relations
 * @property BaseModel $entity
 * @property Payment   $payment
 * @property self      $parent
 * @property User      $user
 * @property HasMany   $children
 * @property HasMany   $records
 */
class AccountingDocument extends BaseModel
{
    use SoftDeletes;

    protected $casts = [
        'type'         => DocumentType::class,
        'is_temporary' => 'boolean',
    ];

    protected $dates = ['paid_at'];

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class, 'payment_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function records(): HasMany
    {
        return $this->hasMany(AccountingRecord::class, 'document_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }

    public function sumCreditorAmountRecords(): Attribute
    {
        return Attribute::make(
            get: function (): float {
                return $this->records->sum('creditor_amount');
            },
        );
    }

    public function sumDebtorAmountRecords(): Attribute
    {
        return Attribute::make(
            get: function (): float {
                return $this->records->sum('debtor_amount');
            },
        );
    }

    public function balanceAmount(): Attribute
    {
        return Attribute::make(
            get: function (): float {
                return $this->sum_creditor_amount_records - $this->sum_debtor_amount_records;
            },
        );
    }
}
