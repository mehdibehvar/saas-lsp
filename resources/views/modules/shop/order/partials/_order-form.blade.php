<div class="row">
    <div class="col-12">
        <form action="{{ route('shop.order.update', $order->id) }}" method="post" class="row"
              data-jsc="ajax-form" data-after-success="refresh">
            @csrf

            <div class="col-12">
                <div class="row d-flex align-items-center">
                    <div class="col-2">
                        کد سفارش:
                    </div>
                    <div class="col-10">
                        {{$order->code}}
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="row d-flex align-items-center">
                    <div class="col-2">
                        آدرس:
                    </div>
                    <div class="col-10">
                        {{$order->address}}
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="row d-flex align-items-center">
                    <div class="col-2">
                        نوع ارسال:
                    </div>
                    <div class="col-10">
                        {{$order->shipment_method->toPersian()}}
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="row d-flex align-items-center">
                    <div class="col-2">
                        مبلغ پرداختی:
                    </div>
                    <div class="col-10">
                        {{number_format($order->pay_amount)}} تومان
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="row">
                    <div class="col-6 me-auto">
                        <div class="row d-flex align-items-center">
                            <div class="col-8">
                                <div class="input-group">
                                    <label style="min-width: auto;">
                                        <span>شماره پیگیری</span>
                                    </label>
                                    <input value="{{$order->shipment_tracking_code}}" name="shipment_tracking_code">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 me-auto ">
                        <div class="row d-flex align-items-center">
                            <div class="col-8">
                                <div class="input-group">
                                    <label style="min-width: auto;">
                                        <span>وضعیت</span>
                                    </label>
                                    <select name="current_status_id">
                                        @foreach($statuses as $status)
                                            <option value="{{$status->id}}" {{$status->id === $order->current_status_id ? 'selected' : ''}}>
                                                {{$status->name_fa}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="row">
                    <div class="col-3 me-auto">
                        <button class="btn-primary w-100 me-1">بروزرسانی</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
