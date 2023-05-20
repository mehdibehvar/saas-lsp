@extends('layouts.base')
@section('title', 'افزودن قلاب')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-anchor"></i>
                    <div class="text">
                        <span class="title">افزودن قلاب</span>
                    </div>
                </div>
            </div>
            <form class="content padding ajax-form" data-jsc="ajax-form" method="post"
                  action="{{ route('cms.hook.create') }}" data-after-success="refresh">
                @csrf
                <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
                <input type="hidden" name="backurl" value="">
                <div class="row justify-content-center pt-2 pt-sm-4 pt-lg-5">
                    <div class="col-xl-7 col-lg-9">
                        <div class="row align-items-center">
                            <div class="col-12">
                                <div class="input">
                                    <input type="text" name="title_fa">
                                    <label>عنوان فارسی</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input">
                                    <input type="text" class="ltr" name="title_en">
                                    <label>عنوان انگلیسی</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input ltr">
                                    <input type="text" name="slug">
                                    <label>slug</label>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>وضعیت قلاب</label>
                                    <select name="status">
                                        @foreach($hookStatus as $status)
                                            <option value="{{ $status->value }}">{{ $status->toPersian() }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>برچسب ها</label>
                                    <select name="tags" class="select-js-tag">
                                        @foreach($tags as $tag)
                                            <option value="{{ $tag->id }}">{{ $tag->name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>دسته‌بندی</label>
                                    <select name="categories" class="select-js-category">
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>دسته‌بندی اصلی</label>
                                    <select name="main_category" class="select-js-main-category">
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mt-3">
                                <textarea class="mini-editor" name="description"
                                          placeholder="توضیحات قلاب را وارد کنید">{{ old('note') ?? '' }}</textarea>
                        </div>
                        <div class="row mt-4">
                            <div class="col-6">
                                <label class="btn sm w-100 position-relative" for="file-file">
                                    <i class="si-file-upload-r"></i>
                                    انتخاب فایل قلاب
                                    <input type="file" name="file" id="file-file" class="d-none">
                                </label>

                            </div>
                            <div class="col-6">
                                <label class="btn sm w-100 position-relative" for="file-banner">
                                    <i class="si-image-upload-r"></i>
                                    انتخاب بنر
                                    <input type="file" name="banner" id="file-banner" class="d-none">
                                </label>

                            </div>
                        </div>
                        <div class="line-separator">
                            این قلاب برای کدام پرسونا مناسب است؟
                        </div>
                        <div class="row mb-3">
                            @foreach($personas as $persona)
                                <div class="col-12">
                                    <div class="card-checked">
                                        <div class="header">
                                            <img class="avatar lg"
                                                 src="{{ \Illuminate\Support\Facades\Storage::url($persona->image ?? '') }}"
                                                 alt="">
                                            <span class="title">{{ $persona->name }}</span>
                                        </div>
                                        <p class="text">{{ $persona->description }}</p>
                                        <input class="hide" type="checkbox" name="persona_ids[]"
                                               value="{{ $persona->id }}"
                                               @if(!empty(old('persona_ids')) && in_array($persona->id, old('persona_ids'))) checked="checked" @endif>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="row mb-3 mt-5 align-items-center">
                            <div class="col-12 text-center">
                                <button type="submit" class="btn-primary px-5">ایجاد قلاب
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
    @include('Script::ckeditor-mini')
    @include('Script::magic-suggest')
    @include('Script::date-picker')
    <script>
        $('.select-js-category').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
        });
        $('.select-js-tag').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
        });
        $('.select-js-main-category').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
            maxSelection: 1
        });
    </script>
@endsection
