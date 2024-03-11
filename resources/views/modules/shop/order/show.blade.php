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
                            <span class="title">مدیریت سفارش</span>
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
                    <div class="row justify-content-center">
                        <div class="col-12 col-lg-10 padding-y">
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
                                    class="col-12 p-2 rounded {{$log->type->value == \App\Modules\Shop\Enums\OrderLogType::                                                           Note->value ? 'bg-primary' : 'bg-warning'}}">
                                    <span class="text-tiny">{{$log->comment}}</span>
                                    <br>
                                    <span class="text-xs">{{$log->created_at_in_persian}}</span>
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
                            <form action="{{ route('shop.order.store-log', $order->id) }}" method="post"
                                  data-jsc="ajax-form" data-after-success="refresh">
                                @csrf

                                <div class="col-12">
                                <textarea class="editor" name="comment"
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
