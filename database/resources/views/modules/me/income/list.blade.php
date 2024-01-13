@extends('layouts.base')
@section('title', 'درآمدهای من')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['درآمدهای من'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="content">
                <div class="list-row active">
                    <div class="content">
                        <div class="scrollable">
                            <img class="lg" src="<?=Vite::asset('resources/assets/img/demo/course/1.png') ?>" alt="">
                            <div class="list-col lg">
                                <small class="subtitle">پرداخت کامل</small>
                                <span class="title"><?= FAKER('course') ?></span>
                            </div>
                            <div class="separator si-receipt"></div>
                            <div class="list-col">
                                <small class="subtitle">تاریخ ثبت نام:</small>
                                <span class="title"><?= FAKER('date') ?></span>
                            </div>
                        </div>
                        <div class="list-col me-auto min-w-fit">
                            <span class="title text-success"><?= 'تسویه شده در ' . FAKER('date') ?></span>
                        </div>
                        <a href="" class="row-icon active btn-circle sm si-chart-bar"></a>
                    </div>
                    <div class="footer active">
                        <div class="card-inline">
                            <table class="text-center">
                                <thead>
                                <tr>
                                    <th class="text-end">عنوان</th>
                                    <th>سررسید پرداخت</th>
                                    <th>وضعیت</th>
                                    <th>مبلغ</th>
                                    <th class="text-start">پرداخت</th>
                                </tr>
                                </thead>
                                <tbody class="b-0">
                                <tr>
                                    <td class="text-end">پرداخت کامل</td>
                                    <td><?= FAKER('date') ?></td>
                                    <td><?= 'پرداخت شده در ' . FAKER('date') ?></td>
                                    <td><?= FAKER('price') . ' تومان' ?></td>
                                    <td class="text-start fw-700"><i class="icon si-check-circle text-success"></i></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @for($i=1;$i<=3;$i++)
                    @relativeInclude('partials._income-item')
                @endfor
            </div>
        </section>
    </div>
@endsection
@section('footer')
@endsection
