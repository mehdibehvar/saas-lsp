@extends('app.default.layout.base')
@section('title', 'افزودن/ویرایش تجربه')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-box"></i>
                    <div class="text">
                        <span class="title">افزودن/ویرایش تجربه</span>
                    </div>
                </div>
            </div>
            <form class="content ajax-form" enctype="multipart/form-data" method="post" action="">
                @csrf
                <div class="row padding-x pt-lg-5 justify-content-center">
                    <div class="col-xxl-8 col-lg-10">
                        <div class="row mt-2 mb-3 align-items-center">
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-md-2 fw-600">نوع تاپیک:</div>
                                    <div class="col-md-10">
                                        <label class="ms-3"><input type="radio" name="type" value=""> سوال متداول</label>
                                        <label class="ms-3"><input type="radio" name="type" value=""> تجربه</label>
                                        <label class="ms-3"><input type="radio" name="type" value=""> دستورالعمل</label>
                                        <label class="ms-3"><input type="radio" name="type" value="">آموزش</label>
                                        <label><input type="radio" name="type"> ارزش</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input-group">
                                    <label>عنوان</label>
                                    <input type="text" name="title">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="editor" name="description"></div>
                            </div>
                            <div class="col-12">
                                <div class="input-group">
                                    <label>در مورد</label>
                                    <select name="" id="" class="select-js-about">
                                        @for($i=0;$i<=0;$i++)
                                            <option value="">{{ 'دوره '.FAKER('course') }}</option>
                                            <option value="">{{ 'جلسه آموزشی '.FAKER('lesson') }}</option>
                                            <option value="">{{ 'مقاله '.FAKER('article') }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>دسته‌بندی</label>
                                    <select name="category" class="select-js-category">
                                        @for($i=0;$i<=10;$i++)
                                            <option value="">{{ FAKER('cat_fa') }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>برچسب‌ها</label>
                                    <select name="tags[]" class="select-js-tags"></select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label>
                                    <input type="checkbox" class="switch">
                                    قابل مشاهده برای کاربران
                                </label>
                            </div>
                            <div class="col-lg-2 col-sm-3 me-auto">
                                <button type="submit" class="btn-primary w-100">
                                    ذخیره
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
    @include('AppScript::magic-suggest')
    <script>
        $('.select-js-about').magicSuggest({
            placeholder: 'جستجو کنید ...',
            cls: 'select-js w-100',
            allowFreeEntries: false,
            maxSelection: 1
        });
        $('.select-js-category').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
            allowFreeEntries: false,
            maxSelection: 1
        });
        $('.select-js-tags').magicSuggest({
            placeholder: 'تایپ یا انتخاب کنید ...',
            cls: 'select-js w-100',
        });
    </script>
    @include('AppScript::quill-editor-multiple')
@endsection
