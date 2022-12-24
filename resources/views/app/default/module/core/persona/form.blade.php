@extends('app.default.layout.base')
@section('title', request()->routeIs('core.persona.edit') ? 'ویرایش پرسونا' : 'افزودن پرسونا')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-file-plus"></i>
                    <div class="text">
                        <span class="title">{{ isset($persona) ? 'ویرایش ' . $persona->name : 'افزودن پرسونا' }}</span>
                    </div>
                </div>
            </div>
            <form class="content ajax-form" enctype="multipart/form-data" method="post" data-after-success="refresh"
                  action="{{ isset($persona) ? route('core.persona.update', $persona->id) : route('core.persona.store') }}">
                @csrf
                <input type="hidden" name="backurl" value="{{ route('core.persona.list') }}">

                <div class="row padding-x pt-lg-5 justify-content-center">
                    <div class="col-xl-7 col-lg-9">
                        <div class="row mt-2 mb-3 align-items-center">
                            <div class="col-12">
                                <div class="input">
                                    <input type="text" name="name" value="{{ $persona->name ?? '' }}">
                                    <label>عنوان پرسونا</label>
                                </div>
                            </div>
                            @isset($persona)
                                <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
                                <input type="hidden" name="entity_type" value="persona">
                                <input type="hidden" name="entity_id" value="{{ $persona->id }}">
                                <div class="col-12">
                                    <div class="input-group">
                                        <label>{!! isset($persona->image) ? '<img style="height:60%" src="'.Storage::url($persona->image).'" alt="'.$persona->name.'" />' : 'تصویر' !!}</label>
                                        <label class="btn primary full" for="file-image">
                                            <i class="si-user-circle"></i>انتخاب تصویر پروفایل <span class="d-none d-sm-inline-flex"> پرسونا</span>
                                            <input type="file" name="image" id="file-image" class="d-none">
                                        </label>
                                    </div>
                                </div>
                            @endisset
                            <div class="col-12 mt-xxl-4">
                                <textarea name="description"
                                          placeholder=" در حداکثر صد کلمه شخصیت این پرسونا را تعریف کنید">{!! $persona->description ?? '' !!}</textarea>
                            </div>
                            <div class="col-sm-8">
                                <label>
                                    <input class="switch" type="checkbox"
                                           name="is_active" {{ isset($persona) && $persona->is_active ? 'checked="checked"' : '' }}>
                                    وضعیت فعال / غیرفعال باشد
                                </label>
                            </div>
                            <div class="col-sm-4">
                                <button type="submit" class="btn-primary w-100">ایجاد پرسونا
                                    <i class="si-arrow-left-r"></i>
                                </button>
                            </div>
                            <div class="col-12">
                                <div class="ajax-response"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </div>
    <style>
        .input-group label {
            position: relative;
        }

        .input-group .upload-progress {
            width: 100%;
            position: absolute;
            height: 46px;
            background-color: #fff;
        }

        .input-group .upload-progress .progress-percent {
            position: absolute;
            width: 100%;
            height: 46px;
            text-align: center;
            line-height: 46px;
            z-index: 9;
        }

        .input-group .upload-progress .progress {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 46px;
        }

    </style>

@endsection

@section('footer')
    @include('AppScript::quill-editor-multiple')
    @include('AppScript::magic-suggest')
    <script src="<?= app_asset_url('js/plugins/just-validate/just-validate.min.js') ?>"></script>
    <script>
        const validation = new window.JustValidate('.ajax-form');
        validation
            .addField('input[name=name]', [
                {
                    rule: 'required',
                    errorMessage: 'نام پرسونا را وارد کنید.',
                },
                {
                    rule: 'maxLength',
                    value: 255,
                    errorMessage: 'نام بسیار طولانی است.',
                },
            ])
            .addField('textarea', [
                {
                    rule: 'maxLength',
                    value: 2048,
                    errorMessage: 'توضیحات بسیار طولانی است.',
                },
            ])
            .addField('input[name=image]', [
                {
                    rule: 'files',
                    value: {
                        files: {
                            types: ['image/jpeg', 'image/svg+xml', 'image/png', 'image/webp', 'image/gif'],
                            // Bytes => 1000B == 1KB
                            maxSize: 250 * 1000,
                            minSize: 1 * 1000,
                        },
                    },
                    errorMessage: 'فایل معتبر نمی باشد.',
                },
            ])
    </script>
@endsection
