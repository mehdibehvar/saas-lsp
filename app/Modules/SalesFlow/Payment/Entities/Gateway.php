<?php

namespace App\Modules\SalesFlow\Payment\Entities;

use App\Core\General\Services\KeyValueStandard\KeyValueCast;
use App\Modules\SalesFlow\Payment\Exceptions\Business\GatewayException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read int $id
 * @property string $name_en
 * @property string $name_fa
 * @property string $driver
 * @property boolean $is_active
 * @property boolean $is_default
 *
 * @property KeyValueCast $auth_info
 *
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property HasMany $payments
 */
class Gateway extends Model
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
            ->where('is_active', '=', 1)
            ->where('name_en', '=', $name)
            ->first();

        return $gateway ?? self::getDefault();
    }

    public static function getDefault(): self
    {
        $gateway = Gateway::query()
            ->where('is_active', '=', 1)
            ->where('is_default', '=', 1)
            ->first();

        if (! $gateway) {
            GatewayException::GatewayNotFound();
        }

        return $gateway;
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'gateway_id');
    }
}
