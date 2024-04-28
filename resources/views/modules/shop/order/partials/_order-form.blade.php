<div class="row">
    <div class="col-lg-12">
        <div class="row d-flex align-items-center">
            <div class="col-2">
                کد سفارش:
            </div>
            <div class="col-10">
                {{$order->code}}
            </div>
        </div>
        <div class="row d-flex align-items-center mt-3">
            <div class="col-2">
                آدرس:
            </div>
            <div class="col-10">
                {{$order->address}}
            </div>
        </div>
        <div class="row d-flex align-items-center mt-3">
            <div class="col-2">
                نوع ارسال:
            </div>
            <div class="col-10">
                {{$order->shipment_method->toPersian()}}
            </div>
        </div>
        <div class="row d-flex align-items-center mt-3">
            <div class="col-2">
                مبلغ پرداختی:
            </div>
            <div class="col-10">
                {{number_format($order->pay_amount)}} تومان
            </div>
        </div>
        <div class="row d-flex align-items-center mt-3">
            <div class="col-2">
                زمان ارسال:
            </div>
            <div class="col-10">
                {{$order->payload['sent_time']??''}}
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        <form action="{{ safe_route('shop.order.update', $order->id) }}" method="post" class="row mt-4"
              data-jsc="ajax-form" data-after-success="refresh">
            @csrf
            <div class="workflow-states without-icon responsive">
                @foreach($statuses as $status)
                    <label class="overflow-hidden" style="--theme: {{ $status->color ?? '#eaeaea' }}">
                        <span class="label-text">{{ $status->name_fa }}</span>
                        <input type="radio" name="current_status_id"
                               data-current_status_id="{{$order->current_status_id}}"
                               data-order_id="{{$order->id}}"
                               data-order_code="{{$order->code}}"
                               data-username="{{$order->user->username}}"
                               data-pay_amount="{{number_format($order->pay_amount)}}"
                               data-date="{{nice_date($order->cart?->created_at, '%d %B Y h:i')}}"
                               data-default_comment_{{$status->id}}="{{$status->default_comment}}"
                               data-status_logs="{{json_encode($order->logs)}}"
                               class="{{$status->position->getJSActionClass()}}"
                               value="{{ $status->id }}" {{ $order->current_status_id == $status->id ? 'checked' : '' }}>
                    </label>
                @endforeach
            </div>
            <div class="input-group">
                <label>توضیحات</label>
                <textarea name="comment" cols="2" rows="2" id="order_comment_{{$order->id}}"></textarea>
            </div>
            <div class="col-12">
                <div class="row">
                    <div class="col-3 me-auto">
                        <button class="btn-primary w-100 me-1">ثبت وضعیت</button>
                    </div>
                </div>
            </div>
        </form>
        <form action="{{ safe_route('shop.order.tracking-code', $order->id) }}" method="post" class="row mt-4"
              data-jsc="ajax-form" data-after-success="refresh">
            @csrf

            @if($order->shipment_tracking_code === null)
                <div class="col-12">
                    <div class="row me-auto">
                        <div class="col-5"></div>
                        <div class="col-4">
                            <div class="input-group">
                                <label style="min-width: auto;">
                                    <span>شماره پیگیری</span>
                                </label>
                                <input {{$order->shipment_tracking_code !== null ? 'disabled':''}}
                                       value="{{$order->shipment_tracking_code}}" name="shipment_tracking_code">
                            </div>
                        </div>
                        <div class="col-3 me-auto">
                            <button class="btn-primary w-100 me-1">ثبت کد پیگیری</button>
                        </div>
                    </div>
                </div>
            @endif
        </form>
    </div>
    <div class="divider"></div>
</div>

@section('footer')
    <script type="module" src="{{ Vite::asset('resources/assets/js/pages/shop-order-form.js') }}"></script>
@endsection
