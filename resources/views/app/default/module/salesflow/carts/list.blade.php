@extends('app.default.layout.base')
@section('title', 'سفارشات')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('app.default.components.general.search-box', ['parent_class' => 'col-xxl-3 col-sm-4 col-6','input_class' => ''])
                <div class="col-xxl-2 col-sm-4 col-6">
                    <select name="" id="" class="select-js-filter">
                        <option value="">همه سفارش ها</option>
                        <option value="">سبد</option>
                        <option value="">در انتظار پرداخت</option>
                        <option value="">پرداخت ناموفق</option>
                        <option value="">پرداخت شده</option>
                        <option value="">لغو شده</option>
                        <option value="">منقضی شده</option>
                    </select>
                </div>
            </div>
            <div class="content">
                <div class="list-row active">
                    <div class="content">
                        <div class="scrollable">
                            <img class="avatar lg" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" alt="<?=FAKER('full_name') ?>">
                            <div class="list-col">
                                <span class="title"><?=FAKER('full_name') ?></span>
                                <small class="subtitle"><?=FAKER('mobile') ?></small>
                            </div>
                            <div class="separator si-receipt d-none d-lg-flex"></div>
                            <div class="list-col">
                                <span class="title"><?=FAKER('course') ?></span>
                                <small class="subtitle"><span class="text-primary">نقدی</span><?=FAKER('price').' میلیون تومان' ?></small>
                            </div>
                            <div class="list-col">
                                <small class="title">seo</small>
                                <small class="subtitle">google</small>
                            </div>
                        </div>
                        <span class="title d-none d-xl-flex">منقضی شده</span>
                        <a href="" class="row-icon active btn-circle sm si-book-open">
                            <span class="badge xs">۲۱</span>
                        </a>
                        <a href="" class="row-icon btn-circle sm si-credit-card">
                            <span class="badge xs">۴</span>
                        </a>
                        <a href="" class="row-icon btn-circle sm si-info"></a>
                    </div>
                    <div class="footer active">
                        <div class="card-inline table-responsive">
                            <table class="text-center">
                                <caption>
                                    <div class="caption">
                                        لیست خرید های کاربر
                                        <span class="badge-success me-auto">
                                        <?=FAKER('price') ?>
                                        تومان
                                    </span>
                                        <span class="badge-primary">
                                        <?=rand(1,4) ?>
                                        خرید
                                    </span>
                                    </div>
                                </caption>
                                <thead>
                                <tr>
                                    <th class="text-end">عنوان دوره</th>
                                    <th>پیشرفت</th>
                                    <th>نوع ثبت نام</th>
                                    <th>تاریخ ثبت نام</th>
                                    <th>تاریخ انقضا</th>
                                    <th>تعهد پرداخت</th>
                                    <th class="text-start">پرداختی</th>
                                </tr>
                                </thead>
                                <tbody class="border-0">
                                <?php $rand_number = rand(1,4) ?>
                                <?php for($i=1;$i<=$rand_number;$i++): ?>
                                <tr>
                                    <td class="text-end"><?=FAKER('course') ?></td>
                                    <td><?=rand(1,100).'%' ?></td>
                                    <td>نقدی</td>
                                    <td><?=FAKER('date') ?></td>
                                    <td>-</td>
                                    <td class="fw-700"><?=FAKER('price') ?></td>
                                    <td class="text-start fw-700"><?=FAKER('price') ?></td>
                                </tr>
                                <?php endfor; ?>
                                <tr class="text-success">
                                    <td colspan="5" class="text-end fw-700"> مجموع برای <?=$rand_number?> دوره</td>
                                    <td class="fw-700"><?=FAKER('price') ?></td>
                                    <td class="fw-700 text-start"><?=FAKER('price') ?></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="footer active">
                        <?php $rand_number = rand(1,4) ?>
                        <div class="card-inline table-responsive px-0">
                            <table class="text-center">
                                <caption>
                                    <div class="caption">
                                        <?=$rand_number ?> اقدام به پرداخت برای این سفارش صورت گرفته است
                                    </div>
                                </caption>
                                <thead>
                                <tr>
                                    <th class="text-end">نوع پرداخت (درگاه)</th>
                                    <th>وضعیت</th>
                                    <th>مبلغ</th>
                                    <th>کد پیگیری</th>
                                    <th>کد خطا</th>
                                    <th>ip</th>
                                    <th>توضیحات</th>
                                    <th class="text-start">تاریخ</th>
                                </tr>
                                </thead>
                                <tbody class="border-0">
                                <?php for($i=1;$i<=$rand_number;$i++): ?>
                                <tr>
                                    <td class="text-end">آنلاین (زرین پال)</td>
                                    <td><?=$i%2==0 ? '<span class="text-success">تایید شده</span>' : '<span class="text-danger">ناموفق</span>' ?></td>
                                    <td><?=FAKER('price') ?></td>
                                    <td><?=$i%2==0 ? rand(100000,999999) : '' ?></td>
                                    <td><?=$i%2==0 ? '' : '<span class="badge-secondary sm">۰</span>' ?></td>
                                    <td><?=FAKER('ip') ?></td>
                                    <td>-</td>
                                    <td class="text-start"><?=FAKER('date') ?></td>
                                </tr>
                                <?php endfor; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="footer active">
                    </div>
                </div>
                @for($i=1;$i<=3;$i++)
                    @include('app.default.module.salesflow.carts.partials._cart-item')
                @endfor
            </div>
        </section>
    </div>
@endsection
@section('modal')
    @include('app.default.module.salesflow.carts.partials._modal-filter')
@endsection
@section('footer')
    @include('app.default.scripts.magic-suggest')
    <script>
        $('.select-js-filter').magicSuggest({
            placeholder: 'فیلتر وضعیت سفارش',
            cls: 'select-js w-100 sm'
        });
        $('.select-js-course').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-skill').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-topic-type').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
    </script>
@endsection
