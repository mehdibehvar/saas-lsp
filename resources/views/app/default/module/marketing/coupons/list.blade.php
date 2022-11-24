@extends('app.default.layout.base')
@section('title', 'کد‌تخفیف')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('app.default.components.general.search-box', ['parent_class' => 'col-xxl-3 col-sm-4 col-8','input_class' => ''])
                <div class="col-4 ltr me-auto">
                    <a href="" class="btn-circle sm si-plus-square"></a>
                </div>
            </div>
            <div class="content">
                <div class="list-row active">
                    <div class="content">
                        <div class="scrollable">
                            <img class="avatar lg" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" alt="<?=FAKER('full_name') ?>">
                            <div class="list-col">
                                <span class="title"><?=FAKER('coupon_code') ?></span>
                                <small class="subtitle">منقضی شده در <?=FAKER('date') ?></small>
                            </div>
                            <div class="separator si-procent-circle d-none d-lg-flex"></div>
                            <div class="list-col">
                                <small class="subtitle"><span><?='ظرفیت: '.rand(1,4) ?></span><span class="text-success">۱ نفر باقی مانده</span></small>
                                <span class="title"><?=FAKER('price').' تومان' ?></span>
                            </div>
                            <div class="list-col">
                                <small class="subtitle">حداقل مبلغ سفارش</small>
                                <span class="title"><?=FAKER('price').' تومان' ?></span>
                            </div>
                            <div class="list-col lg">
                                <small class="subtitle"><?=rand(1,4).' استفاده ('.FAKER('course').')' ?></small>
                                <span class="title"><?=FAKER('price').' تومان فروش' ?></span>
                            </div>
                        </div>
                        <span class="title text-danger d-none d-md-flex">منقضی شده</span>
                        <a href="" class="row-icon active btn-circle sm si-edit-3"></a>
                    </div>
                    <div class="footer active">
                        <div class="card-inline row">
                            <div class="col-12">
                                <span class="card-title">ویرایش کد تخفیف :</span>
                            </div>
                            <div class="col-lg-2 col-sm-4 col-6">
                                <div class="input">
                                    <input type="text" name="" class="ltr" value="<?=FAKER('coupon_code') ?>">
                                    <label>کوپن</label>
                                </div>
                            </div>
                            <div class="col-lg-2 col-sm-4 col-6">
                                <div class="input">
                                    <input type="text" name="" class="ltr" value="<?=FAKER('price') ?>">
                                    <label>مبلغ(تومان)</label>
                                </div>
                            </div>
                            <div class="col-lg-2 col-sm-4 col-6">
                                <div class="input">
                                    <input type="text" name="" class="ltr" value="<?=FAKER('date') ?>">
                                    <label>انقضا</label>
                                </div>
                            </div>
                            <div class="col-lg-2 col-sm-4 col-6">
                                <div class="input">
                                    <input type="text" name="" class="ltr" value="۱">
                                    <label>انقضا</label>
                                </div>
                            </div>
                            <div class="col-lg-2 col-sm-4 col-6">
                                <div class="input">
                                    <input type="text" name="" class="ltr" value="<?=FAKER('price') ?>">
                                    <label>انقضا</label>
                                </div>
                            </div>
                            <div class="col-lg-2 col-sm-4 col-6">
                                <button class="btn-primary w-100">آپدیت</button>
                            </div>
                        </div>
                    </div>
                </div>
                @for($i=1;$i<=3;$i++)
                    @include('app.default.module.marketing.coupons.partials._coupon-item')
                @endfor
            </div>
        </section>
    </div>
@endsection
@section('modal')
    @include('app.default.module.marketing.coupons.partials._modal-add-coupon')
@endsection
@section('footer')
    @include('app.default.scripts.date-picker')
    @include('app.default.scripts.magic-suggest')
    <script>
        $('.select-js-courses').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-user').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-students').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
    </script>
@endsection
