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
use App\Modules\Shop\Entities\Product as ShopProduct;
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
    }

    protected $casts = [
        'shipment_method' => OrderShipmentMethod::class,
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
        return $this->belongsTo(CartStatus::class, 'current_status_id');
    }

    public static function direct(CartItem $item, User $user, Payment $payment)
    {

        $order = new self();
        $order->user_id = $user->id;
        $order->cart_id = $item->cart_id;
        $order->payment_id = $payment->id;
        $order->pay_amount = $item->amountPaidForThisItem();
        //$order->shipment_method = OrderShipmentMethod::Direct->value;
        //$order->address = $item->cart->address;
        $customStatus = CustomStatus::query()
            ->where('entity_type', CustomStatusEntity::ShopOrders->value)
            ->where('position', CustomStatusPosition::Start->value)
            ->first();
        $order->current_status_id = $customStatus?->id;

        return $order;
    }

    public function generateRandomCode()
    {

        $this->code = random_int(100000000, 999999999);
        $this->save();
    }

}
