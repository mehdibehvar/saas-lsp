@extends('layouts.base')
@php($title = request()->routeIs('core.entityCustomTypes.edit') ? 'ویرایش' : 'افزودن')
@section('title', $title)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('core.entityCustomTypes.list', ['et' => request('et')]) => 'تایپ‌های اختصاصی', $title])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-file-plus"></i>
                    <div class="text">
                        <span class="title">{{ isset($entityCustomType) ? 'ویرایش ' . $entityCustomType->name : 'افزودن تایپ' }}</span>
                    </div>
                </div>
            </div>
            <form class="content" enctype="multipart/form-data" method="post"
                  data-after-success="refresh" data-jsc="ajax-form"
                  action="{{ isset($entityCustomType) ? route('core.entityCustomTypes.update', $entityCustomType->id) : route('core.entityCustomTypes.store') }}">
                @csrf
                <input type="hidden" name="backurl"
                       value="{{ route('core.entityCustomTypes.list', ['et' => request('et')]) }}">
                <input type="hidden" name="entity" value="{{ request('et') }}">

                <div class="row padding-x pt-lg-5 justify-content-center">
                    <div class="col-xl-7 col-lg-9">
                        <div class="row mt-2 mb-3 align-items-center">
                            <div class="col-12 col-lg-6">
                                <div class="input">
                                    <input type="text" name="name_en" value="{{ $entityCustomType->name_en ?? '' }}">
                                    <label>نام انگلیسی تایپ</label>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6">
                                <div class="input">
                                    <input type="text" name="name_fa" value="{{ $entityCustomType->name_fa ?? '' }}">
                                    <label>نام فارسی تایپ</label>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6">
                                <div class="input">
                                    <input type="text" name="icon"
                                           value="{{ $entityCustomType->payload['icon'] ?? '' }}">
                                    <label>ایکون</label>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6">
                                <div class="input-group">
                                    <label>رنگ</label>
                                    <input type="color" style="padding: 0 !important" name="color"
                                           value="{{ $entityCustomType->payload['color'] ?? '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                                <textarea name="description"
                                          placeholder="توضیحات">{!! $entityCustomType->description ?? '' !!}</textarea>
                        </div>
                        <p class="mt-3">داده های اضافی</p>
                        @php($i = 0)
                        @isset($entityCustomType->payload)
                            @foreach(collect($entityCustomType->payload)->except(['color', 'icon']) as $key => $value)
                                <div class="col-12 metadata mt-3">
                                    <div class="row">
                                        <div class="col-12 col-sm-5">
                                            <div class="input">
                                                <input type="text" class="key" name="keys[{{ $i }}]" value="{{ $key }}">
                                                <label>کلید</label>
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-5">
                                            <div class="input">
                                                <input type="text" class="value" name="values[{{ $i }}]"
                                                       value="{{ $value }}">
                                                <label>مقدار</label>
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-2 d-flex align-items-center">
                                            <a class="btn btn-outline-danger w-100 h-100 delete-meta" href="#">
                                                <i class="si-trash"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                @php(++$i)
                            @endforeach
                        @endisset
                        <div class="col-12 metadata mt-3">
                            <div class="row">
                                <div class="col-12 col-sm-5">
                                    <div class="input">
                                        <input type="text" class="key" name="keys[{{ $i }}]" value="">
                                        <label>کلید</label>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-5">
                                    <div class="input">
                                        <input type="text" class="value" name="values[{{ $i }}]" value="">
                                        <label>مقدار</label>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-2 d-flex align-items-center">
                                    <a class="btn btn-outline-danger w-100 h-100 delete-meta" href="#">
                                        <i class="si-trash"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mb-3 mt-2">
                            <a href="#" class="mb-2 text-primary fs-13 add-meta">افزودن دیتا</a>
                        </div>
                        <div class="col-sm-4 mt-3">
                            <button type="submit" class="btn-primary w-100">ایجاد تایپ
                                <i class="si-arrow-left-r"></i>
                            </button>
                        </div>
                        <div class="col-12">
                            <div class="ajax-response"></div>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </div>
@endsection

@section('footer')
    <script src="<?= asset('js/plugins/just-validate/just-validate.min.js') ?>"></script>
    <script>
        const validation = new window.JustValidate('form[data-jsc=ajax-form]');
        validation
            .addField('input[name=name_fa]', [
                {
                    rule: 'required',
                    errorMessage: 'نام فارسی تایپ را وارد کنید.',
                },
                {
                    rule: 'maxLength',
                    value: 512,
                    errorMessage: 'نام فارسی بسیار طولانی است.',
                },
            ])
            .addField('input[name=name_en]', [
                {
                    rule: 'required',
                    errorMessage: 'نام انگلیسی تایپ را وارد کنید.',
                },
                {
                    rule: 'maxLength',
                    value: 255,
                    errorMessage: 'نام انگلیسی بسیار طولانی است.',
                },
            ])
            .addField('textarea', [
                {
                    rule: 'maxLength',
                    value: 2048,
                    errorMessage: 'توضیحات بسیار طولانی است.',
                },
            ]);

        $(document).on('click', '.add-meta', function (e) {
            e.preventDefault();

            let lastOption = $('form .metadata:last'),
                html = lastOption.clone(),
                name = lastOption.find('input').attr('name'),
                id = name.replace('keys[', '').replace(']', '');

            ++id;
            html.find('input.key').attr('name', 'keys[' + id + ']');
            html.find('input.value').attr('name', 'values[' + id + ']');
            html.find('input.key').val('');
            html.find('input.value').val('');

            lastOption.after(html)
        });

        $(document).on('click', '.delete-meta', function (e) {
            e.preventDefault();

            $(this).parent().parent().parent().remove();
        })
    </script>
@endsection
