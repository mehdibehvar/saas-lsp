@extends('layouts.base')
@php($title = request()->routeIs('core.superTypes.edit') ? 'ویرایش' : 'افزودن')
@section('title', $title)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('core.superTypes.list', ['et' => request('et')]) => 'تایپ‌های اختصاصی', $title])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-file-plus"></i>
                    <div class="text">
                        <span
                            class="title">{{ isset($superType) ? 'ویرایش ' . $superType->name : 'افزودن تایپ' }}</span>
                    </div>
                </div>
            </div>
            <form class="content" enctype="multipart/form-data" method="post"
                  data-after-success="refresh" data-jsc="ajax-form"
                  action="{{ isset($superType) ? safe_route('core.superTypes.update', $superType->id) : safe_route('core.superTypes.store') }}">
                @csrf
                <input type="hidden" name="backurl"
                       value="{{ safe_route('core.superTypes.list', request()->all()) }}">
                <input type="hidden" name="entity_type" value="{{ request('et') }}">

                <div class="row padding-x pt-lg-5 justify-content-center">
                    <div class="col-lg-9">
                        <div class="row mt-2 mb-3 align-items-center">
                            <div class="col-12 col-lg-6">
                                <div class="input-group">
                                    <label>نام فارسی تایپ</label>
                                    <input type="text" name="name_fa" value="{{ $superType->name_fa ?? '' }}">
                                </div>
                            </div>
                            <div class="col-12 col-lg-6">
                                <div class="input-group">
                                    <input class="ltr" type="text" name="name_en"
                                           value="{{ $superType->name_en ?? '' }}">
                                    <label>نام انگلیسی تایپ</label>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6">
                                <div class="input-group">
                                    <label style="min-width: auto">ایکون</label>
                                    <select name="icon_class" class="select2_template_icon"></select>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6">
                                <div class="input-group">
                                    <label>رنگ</label>
                                    <input type="color" style="padding: 0 !important" name="color"
                                           value="{{ $superType->payload['color'] ?? '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                                <textarea name="description"
                                          placeholder="توضیحات">{!! $superType->description ?? '' !!}</textarea>
                        </div>
                        <p class="mt-3">داده های اضافی</p>
                        @php($i = 0)
                        @isset($superType->payload)
                            @foreach(collect($superType->payload)->except(['color', 'icon']) as $key => $value)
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
                            <button type="submit" class="btn-primary w-100">ارسال
                                <i class="si-arrow-left-r"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </div>
@endsection

@section('footer')
    <script src="{{ Vite::asset('resources/assets/js/configs/just-validate.js')}}" type="module"></script>
    <script type="module">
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
        });

        $(document).ready(function () {
            var data_template_icon = {!! json_encode($icons) !!};
            $('.select2_template_icon').select2({
                selected: function (data) {
                    console.log(data)
                },
                data: data_template_icon,
                escapeMarkup: function (markup) {
                    return markup;
                },
                templateResult: function (data) {
                    return data.result;
                },
                templateSelection: function (data) {
                    return data.selection;
                }
            });
        });
    </script>
@endsection
