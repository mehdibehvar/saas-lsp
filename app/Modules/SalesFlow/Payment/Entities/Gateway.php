<?php

namespace App\Modules\SalesFlow\Payment\Entities;

use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Exceptions\Technical\GatewayException;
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
 * @property array $auth_info
 *
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property HasMany $payments
 */
class Gateway extends Model
{
    use SoftDeletes;

    protected $table = 'payment_gateways';

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean',
        'is_default' => 'boolean',
        'auth_info' => 'array',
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

    public static function deserializeAuthInfo(string $info)
    {
        $data = [];
        foreach (preg_split('/\n|\r/', $info, -1, PREG_SPLIT_NO_EMPTY) as $item) {
            if (empty($item)) {
                continue;
            }
            $configure = explode(':', $item);
            $data[$configure[0]] = $configure[1];
        }

        return $data;
    }

    public function serializeAuthInfo()
    {
        $str = '';
        foreach ($this->auth_info as $key => $value) {
            $str .= "$key:$value\n";
        }

        return $str;
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'gateway_id');
    }
}
