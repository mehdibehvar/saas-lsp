<?php

namespace App\Modules\Shop\Entities;

use App\Core\Attribute\Entities\Attribute;
use App\Core\CustomStatus\Entities\CustomStatus;
use App\Core\CustomStatus\Enums\CustomStatusEntity;
use App\Core\CustomStatus\Enums\CustomStatusPosition;
use App\Core\GalleryImage\Entities\GalleryImage;
use App\Core\Term\Entities\Term;
use App\Core\User\Entities\User;
use App\Modules\Organization\Entities\Organization;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use App\Modules\Shop\Entities\Product as ShopProduct;
use App\Modules\Shop\Enums\OrderPaymentStatus;
use App\Modules\Shop\Enums\OrderShipmentMethod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $table = 'shop_orders';
    protected $guarded = ['id'];
    protected $perPage = 20;

    protected static function booted()
    {
        static::created(function ($model) {
            $model->generateRandomCode();
        });
        static::saved(function (Model $model) {
            if ($model->isDirty('current_status_id')) {
                $status = $model->status;

                $statusLogs = $model->status_logs ?? [];
                $statusLogs[] = ['id' => $status->id, 'value' => $status->name_fa];
                $model->updateQuietly(['status_logs' => collect($statusLogs)->unique('id')->toArray()]);
            }
        });
    }

    protected $casts = [
        'shipment_method' => OrderShipmentMethod::class,
        'payment_status' => OrderPaymentStatus::class,
        'address' => 'array',
        'status_logs' => 'array',
        'payload' => 'array',
    ];


    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function status()
    {
        return $this->belongsTo(CustomStatus::class, 'current_status_id');
    }

    public static function direct(CartItem $item, User $user, Payment $payment)
    {

        $order = new self();
        $order->where('user_id', $user->id)
            ->where('cart_id', $item->cart_id)
            ->where('payment_id', $payment->id);
        return $order->first();
    }

    public function generateRandomCode()
    {

        $this->code = random_int(100000, 999999);
        $this->save();
    }

}
