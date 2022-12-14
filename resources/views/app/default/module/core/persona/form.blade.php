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
            <form class="content ajax-form" enctype="multipart/form-data" method="post" action="">
                @csrf
                <div class="row padding-x pt-lg-5 justify-content-center">
                    <div class="col-xl-7 col-lg-9">
                        <div class="row mt-2 mb-3 align-items-center">
                            <div class="col-12">
                                <div class="input">
                                    <input type="text" name="name" value="{{ $persona->name ?? '' }}">
                                    <label>عنوان پرسونا</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input-group">
                                    <label>{!! isset($persona->image) ? '<img style="height:60%" src="'.Storage::url($persona->image).'" alt="'.$persona->name.'" />' : 'تصویر' !!}</label>
                                    <label class="btn primary full" for="file-image">
                                        <i class="si-user-circle"></i>انتخاب تصویر پروفایل <span class="d-none d-sm-inline-flex"> پرسونا</span>
                                        <input type="file" name="image" id="file-image" class="d-none">
                                    </label>
                                </div>
                            </div>
                            <div class="col-12 mt-xxl-4">
                                <div class="editor" name="description" placeholder="نکات مهم برای نویسنده مقاله">{!! $persona->description ?? '' !!}</div>
                            </div>
                            <div class="col-sm-8">
                                <label>
                                    <input class="switch" type="checkbox" name="is_active" {{ isset($persona) && $persona->is_active ? 'checked="checked"' : '' }}>
                                    وضعیت فعال / غیرفعال باشد
                                </label>
                            </div>
                            <div class="col-sm-4">
                                <button type="submit" class="btn-primary w-100">ایجاد پرسونا
                                    <i class="si-arrow-left-r"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </div>
@endsection
@section('footer')
    @include('AppScript::date-picker')
    @include('AppScript::quill-editor-multiple')
    @include('AppScript::magic-suggest')
    <script>
        $('.select-js-category').magicSuggest({
            placeholder: 'دسته‌بندی را انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-author').magicSuggest({
            placeholder: 'نویسنده را انتخاب کنید...',
            cls: 'select-js w-100'
        });
    </script>
@endsection
