@extends('app.default.layout.base')
@section('title', 'ویرایش نمرات '.FAKER('quiz'))
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-edit-3"></i>
                    <div class="text">
                        <span class="title">{{ 'ویرایش نمرات '.FAKER('quiz') }}</span>
                    </div>
                </div>
            </div>
            <form class="content padding ajax-form" method="post" action="<?= site_url('/app/product/save') ?>">
                <div class="row justify-content-center">
                    <div class="col-lg-8 padding-y d-flex flex-column align-items-center">
                        <table class="item-padding lg bordered-tr hover-primary">
                            <thead>
                            <tr>
                                <th>عنوان سوال</th>
                                <th class="text-center" style="width: 150px">نمره</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td class="fw-700 fs-17 bg-primary-7 text-primary">نمره گروهی برای تمامی سوالات</td>
                                <td class="d-inline-flex bg-primary-7" style="width: 150px">
                                    <input type="range" min="1" max="100" value="0">
                                    <span class="fw-700 text-primary pe-3 position-relative top-pos-3">{{ PERSIAN_NUMBER(rand(1,10)) }}</span>
                                </td>
                            </tr>

                            @for($i=1;$i<=20;$i++)
                                @relativeInclude('partials._form-editor-item')
                            @endfor
                            </tbody>
                        </table>
                        <button class="btn-primary mt-5 px-4">ذخیره نمرات</button>
                    </div>
                </div>
            </form>
        </section>
    </div>
@endsection
@section('modals')
@endsection
@section('footer')
@endsection
