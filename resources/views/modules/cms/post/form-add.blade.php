@extends('layouts.base')
@section('title', 'افزودن مقاله')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('cms.post.list') => 'مقالات', 'افزودن مقاله'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-chart-bar"></i>
                    <div class="text">
                        <span class="title">افزودن مقاله <span class="badge-primary sm me-2">فاز اول</span></span>
                    </div>
                </div>
            </div>
            <form class="content padding" data-jsc="ajax-form" method="post" action="{{ safe_route('cms.post.create') }}"
                data-after-success="refresh">
                @csrf
                <div class="row justify-content-center pt-2 pt-sm-4 pt-lg-5">
                    <div class="col-xl-7 col-lg-9">
                        <div class="row align-items-center">
                            <div class="col-12">
                                <div class="input-group">
                                    <label>عنوان</label>
                                    <input type="text" name="title" value="{{ old('title') ?? '' }}">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input-group ltr">
                                    <label>slug</label>
                                    <input type="text" name="slug" value="{{ old('slug') ?? '' }}">
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="input-group">
                                    <label>پرسونا</label>
                                    <select multiple name="persona_ids[]" id="personas_list"
                                        data-placeholder="این مقاله برای کدام پرسونا مناسب است؟
" class="select2-template"
                                        data-ajax_url="{{ safe_route('core.persona.getForSelect') }}"
                                        data-template="persona" data-maximum-selection-length="1">
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>نوع مقاله</label>
                                    <select name="type">
                                        @foreach (\App\Modules\CMS\Enums\PostType::cases() as $postType)
                                            <option value="{{ $postType->value }}"
                                                @if ($postType->value == old('type')) selected="selected" @endif>
                                                {{ $postType->toPersian() }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>دسته‌بندی اصلی</label>
                                    <select name="main_category" class="select2">
                                        <option value="" selected="selected">انتخاب کنید</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="input-group">
                                    <label>سایر دسته‌بندی ها</label>
                                    <select name="categories[]" class="select2" multiple>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                @if (!empty(old('category')) && in_array($category->id, old('category'))) selected="selected" @endif>
                                                {{ $category->name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="input-group">
                                    <label>برچسب ها</label>
                                    <select name="tags[]" class="select2" multiple>
                                        <option></option>
                                        @foreach ($tags as $tag)
                                            <option value="{{ $tag->id }}"
                                                @if (!empty(old('tag')) && in_array($tag, old('tag'))) selected="selected" @endif>
                                                {{ $tag->name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3 align-items-center">
                            <div class="col-sm-7">
                                <div class="input-group">
                                    <label>نویسنده</label>
                                    <select data-placeholder="نویسنده" name="author_id" class="select2-template"
                                        data-template="simple-users"
                                        data-data_path="result"
                                        data-searchable-fields="id,mobile,email,display_name,real_name,slug,city"
                                        data-ajax_url="{{ safe_route('core.user.api.admin.v3.user.index',
                                        ['module' => 'cms' , 'permission_type' => 'create'])}}"
                                        data-class="sm b-0"
                                        data-dropdown-class="b-0">
                                    </select>
                                    {{-- <select name="author_id" class="select2_user_avatar"></select> --}}
                                </div>
                            </div>
                            <div class="col-sm-5">
                                <div class="input-group">
                                    <label>تاریخ انتشار</label>
                                    <input type="text" class="datepicker ltr" name="deadline"
                                        value="{{ old('deadline') ?? '' }}">
                                </div>
                            </div>
                            <div class="col-12">
                                <textarea name="note" placeholder="نکات مهم برای نویسنده مقاله" rows="5"></textarea>
                            </div>
                        </div>
                        <div class="col-12 text-center mb-3 mt-3">
                            <button type="submit" class="btn-primary px-5">ایجاد مقاله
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

    @include('Script::date-picker')
@endsection
