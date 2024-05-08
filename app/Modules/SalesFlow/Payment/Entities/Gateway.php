<?php

declare(strict_types=1);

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

use App\Core\General\Services\KeyValueStandard\KeyValueCast;
use App\Models\BaseModel;
use App\Modules\SalesFlow\Payment\Exceptions\Business\GatewayException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name_en
 * @property string $name_fa
 * @property string $driver
 * @property bool $is_active
 * @property bool $is_default
 * @property KeyValueCast $auth_info
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property HasMany $payments
 *
 * @method static Builder search(?string $searchKey, bool $inClient = false)
 */
class Gateway extends BaseModel
{
    use SoftDeletes;

    protected $table = 'salesflow_payment_gateways';

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean',
        'is_default' => 'boolean',
        'auth_info' => KeyValueCast::class,
    ];

    public static function getCurrent($name = null)
    {
        $gateway = self::query()
            ->where('is_active', '=', true)
            ->where('name_en', '=', $name)
            ->first();

        return $gateway ?? self::getDefault();
    }

    public static function getDefault(): self
    {
        $gateway = self::query()
            ->where('is_active', '=', true)
            ->where('is_default', '=', true)
            ->first();

        if (! $gateway) {
            GatewayException::GatewayNotFound();
        }

        return $gateway;
    }

    public function getStatuses(): array
    {
        return config("payment.drivers.{$this->driver}.statuses", []);
    }

    public function getRetryStatusesForVerify(): array
    {
        return config("payment.drivers.{$this->driver}.retryStatusesForVerify", []);
    }

    public function isInstallmentPaymentAvailable(): bool
    {
        return config("payment.drivers.{$this->driver}.isInstallmentPaymentAvailable", false);
    }


    public function getFeePercentage(): float
    {
        return config("payment.drivers.{$this->driver}.feePercentage", 0);
    }

    public function isActive(): bool
    {
        return true === $this->is_active;
    }

    public function isSnapPay(): bool
    {
        return $this->driver === 'snappay';
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'gateway_id');
    }

    public function scopeSearch(Builder $query, ?string $searchKey, bool $inClient = false)
    {
        if (empty($searchKey)) {
            return $query;
        }

        return $query->where(static function (Builder $query) use ($searchKey, $inClient): void {
            $query
                ->when(! $inClient, static function (Builder $query) use ($searchKey): void {
                    $query->orWhere('id', '=', $searchKey);
                })
                ->orWhere('name_en', 'LIKE', "%{$searchKey}%")
                ->orWhere('name_fa', 'LIKE', "%{$searchKey}%");
        });
    }
}
