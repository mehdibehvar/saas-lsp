@extends('app.default.layout.base')
@section('title', 'افزودن کاندیدا')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-box"></i>
                    <div class="text">
                        <span class="title">افزودن کاندیدا</span>
                    </div>
                </div>
            </div>
            <div class="content padding">
                <div class="row justify-content-center">
                    <div class="col-lg-7 padding-y">
                        <form class="row align-items-center ajax-form" method="post" action="<?= site_url('/app/product/save') ?>">
                            <div class="col-12">
                                <div class="input-group">
                                    <label>عنوان کاندیدا</label>
                                    <input type="text" name="title">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input-group">
                                    <label>لینک ویدیو معرفی</label>
                                    <input type="text" name="title" class="ltr" placeholder="url">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="editor" name="content"></div>
                            </div>
                            <div class="col-lg-3 mt-4 me-auto">
                                <button type="submit" class="btn-primary w-100">ذخیره و ارسال</button>
                            </div>
                            <div class="ajax-response mt-4"></div>
                        </form>
                        <div class="row align-items-center">
                            <div class="col-12">
                                <div class="line-separator">
                                    <div class="ms-2"><i class="si-mic-r fs-29 position-relative top-pos-4"></i></div>
                                    توصیه‌های صوتی
                                    <button class="btn-success sm me-auto" onclick="toggleClass(this, '.form-add-voice', 'd-none')">
                                        <i class="si-plus-r"></i> افزودن
                                    </button>
                                </div>
                            </div>
                            <div class="col-12 mx-0 form-add-voice d-none">
                                <div class="list-row-simple mx-0 row">
                                    <div class="col-lg-6 pe-0">
                                        <div class="input-group">
                                            <label class="min-w-fit">آدرس فایل صوتی</label>
                                            <input type="text" class="ltr" placeholder="ltr">
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="input-group">
                                            <label class="min-w-fit">کاربر</label>
                                            <select name="" id="" class="select-js-add-voice">
                                                @for($i=0;$i<=10;$i++)
                                                    <option value="">{{ FAKER('full_name') }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 ps-0">
                                        <button class="w-100 btn-success">
                                             ذخیره
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                @for($i=0;$i<=4;$i++)
                                    <div class="list-row sm">
                                        <div class="content">
                                            <div class="scrollable">
                                                <img class="avatar lg" src="<?= app_asset_url('img/demo/avatar').'/'.FAKER('avatar') ?>">
                                                <div class="list-col full">
                                                    <span class="title">{{ FAKER('full_name') }}</span>
                                                </div>
                                            </div>
                                            <a target="_blank" href="" class="row-icon btn-circle sm si-edit-3"></a>
                                        </div>
                                    </div>

                                @endfor
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('footer')
    @include('AppScript::quill-editor-multiple')
    @include('AppScript::magic-suggest')
    @include('AppScript::date-picker')
    <script>

        $('.select-js-add-voice').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100 sm'
        });
    </script>
@endsection
