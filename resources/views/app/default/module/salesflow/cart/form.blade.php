@extends('app.default.layout.base')
@section('title', 'فورم تست سبد خرید')
@section('breadcrumb')
    @component('AppComponent::breadcrumbs')
        @slot('items', [route('salesflow.cart.list') => 'سفارشات', 'فورم تست سبد خرید'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-file-plus"></i>
                    <div class="text">
                        <span class="title">تست کن اگر چیزی پیدا کردی جایزه داره</span>
                    </div>
                </div>
            </div>

            <div class="content">
                <div class="mb-5 mt-3 row padding-x justify-content-center">
                    <div class="col-xl-11">
                        <div class="row align-items-center">
                            <div class="col-12">
                                <div class="title">آيتم ها</div>

                            </div>
                        </div>
                    </div>
                </div>

                <form enctype="multipart/form-data" method="post"
                      data-after-success="refresh" data-jsc="ajax-form"
                      action="{{ route('salesflow.cart.store') }}">
                    @csrf
                    <input type="hidden" name="backurl" value="{{ route('salesflow.cart.list') }}">

                    <div class="row padding-x justify-content-center">
                        <div class="col-xl-11">
                            <div class="row mt-2 mb-3 align-items-center">
                                <div class="title">افزودن آیتم</div>
                                <div class="col-lg-6 col-12">
                                    <div class="input-group">
                                        <label for="product">محصول</label>
                                        <select name="product" id="product">
                                            <option value="">انتخاب کنید ...</option>
                                            @foreach($products as $id => $title)
                                                <option value="{{ $id }}">{{ $title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
{{--                                <div class="col-lg-6 col-12">--}}
{{--                                    <div class="input-group">--}}
{{--                                        <label for="chapter">سرفصل</label>--}}
{{--                                        <select name="chapter" id="chapter">--}}
{{--                                            <option value="">انتخاب کنید ...</option>--}}
{{--                                            @foreach($chapters as $id => $title)--}}
{{--                                                <option value="{{ $id }}">{{ $title }}</option>--}}
{{--                                            @endforeach--}}
{{--                                        </select>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
                                <div class="col-lg-6 col-12">
                                    <div class="input">
                                        <input type="number" name="quantity" value="">
                                        <label>تعداد</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn-primary px-5 me-auto">ذخیره</button>
                                </div>
                                <div class="col-12">
                                    <div class="ajax-response"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </div>
@endsection
