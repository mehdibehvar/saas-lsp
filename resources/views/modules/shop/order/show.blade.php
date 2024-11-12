@extends('layouts.base')
@section('title', 'مدیریت سفارش')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('shop.order.list')=>'سفارشات','مدیریت سفارش'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <div class="dash-content p-stable d-flex flex-column flex-xl-row">
            <section class="parent min-h-fit">
                <div class="header p-0 card-info responsive-md">
                    <div class="item active">
                        <i class="icon si-box"></i>
                        <div class="text">
                            <span class="title">سفارش {{$order->code}}</span>
                        </div>
                    </div>
                    <div class="item py-0 me-auto padding-s">
                        <button class="btn-success btn sm">
                            <i class="si-diskette d-none d-sm-flex"></i>
                            ذخیره و ارسال
                        </button>
                    </div>
                </div>
                <div class="content padding">
                    <div class="row">
                        <div class="col-12 col-lg-12 padding-y">
                            <div class="text mb-4">
                                <div class="title" style="font-weight:bold;">مشخصات کاربر</div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center justify-content-center gap-3">
                                    <div class="">
                                        <img class="avatar lg" src="{{ $order->user?->avatar_image['url'] ?? ''  }}"
                                             data-tooltip=" آیدی کاربر: {{ $order->user?->id }}">
                                    </div>
                                    <div>
                                         <span class="title">
                                        {{ $order->user?->real_name ?? $order->user?->display_name }} </span>
                                        <br>
                                        <span
                                            class="subtitle">{{$order->user->shopOrders()->count()}} خرید مجموعا {{number_format($order->user->shopOrders()->sum('pay_amount'))}} تومان </span>
                                    </div>
                                </div>
                                <div class="d-flex flex-column align-items-start justify-content-end">
                                    <small
                                        class="subtitle me-1">
                                        {{ !is_null($order->user?->mobile) ? to_persian($order->user->mobile) : ''}}</small>
                                    <small class="subtitle">{{ $order->user?->email }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-12 mb-2">
                            <div class="text mb-4">
                                <div class="title" style="font-weight:bold;">مشخصات آدرس</div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    @forelse ($order->user->addresses()->get() as $address)
                                        <div class="w-full mb-2">
                                            <label>
                                                <input
                                                    {{$address->id == $order->address_id ? 'checked':''}} type="radio"
                                                    name="color">
                                                {{$address->province->name}} ، {{$address->city->name}}
                                                ، {{$address->address}} ، کد پستی : {{$address->postal_code}}
                                            </label>
                                        </div>
                                    @empty
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-12 mb-2">
                            <div class="text mb-4">
                                <div class="title" style="font-weight:bold;">مشخصات محصولات</div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    @include('modules.salesflow.shared.cart-items', ['items' => $order->cart?->items??[]])                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-12 mb-2">
                            <div class="text mb-4">
                                <div class="title" style="font-weight:bold;">جزییات سفارش</div>
                            </div>
                            @relativeInclude('partials._order-form',['order'=> $order])
                        </div>
                    </div>
                </div>
            </section>
            <section class="parent radius sm min-h-fit full--xl">
                <section class="collapse">
                    <div class="header">
                        <span class="title">یادداشت های سفارش</span>
                        <span
                            class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                            onclick="toggleClass(this, 'closest.collapse', 'collapsed')"
                        ></span>
                    </div>
                    <div
                        class="content collapse-content padding-x padding-bottom"
                    >
                        <div class="row">
                            @foreach($order->logs as $log)
                                <div
                                    class="col-12 p-2 {{$log->type->value == \App\Modules\Shop\Enums\OrderLogType::                                                           Note->value ? 'bg-primary' : 'bg-success-40'}}"
                                    style="border-radius:8px">
                                    <span class="text-tiny">{{$log->comment}}</span>
                                    <br>
                                    <span class="text-xs"> تاریخ : {{$log->created_at['main']}}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>
                <section class="collapse">
                    <div class="header">
                        <span class="title">افزودن یادداشت</span>
                        <span
                            class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                            onclick="toggleClass(this, 'closest.collapse', 'collapsed')"
                        ></span>
                    </div>
                    <div
                        class="content collapse-content padding-x padding-bottom"
                    >
                        <div class="row">
                            <form action="{{ safe_route('shop.order.store-log', $order->id) }}" method="post"
                                  data-jsc="ajax-form" data-after-success="refresh">
                                @csrf

                                <div class="col-12">
                                <textarea class="editor" name="comment"
                                          data-et="{{ $order->getMorphClass() }}" data-ei="{{ $order->id }}"
                                          placeholder="متن خود را بنویسید">{{ old('description') ?? '' }}</textarea>
                                </div>
                                <div class="d-flex align-items-center justify-content-between py-0 me-auto mt-1">
                                    <select class="sm w-50" name="show_to_user">
                                        <option value="0">یادداشت خصوصی</option>
                                        <option value="1">یادداشت برای خریدار</option>
                                    </select>
                                    <button type="submit" class="btn-success btn sm">
                                        ذخیره
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </section>
            </section>
        </div>
    </div>
@endsection
@section('footer')

@endsection
