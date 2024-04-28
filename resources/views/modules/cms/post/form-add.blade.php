@extends('layouts.base')
@section('title', 'افزودن مقاله')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('cms.post.list')=>'مقالات','افزودن مقاله'])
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
            <form class="content padding ajax-form" data-jsc="ajax-form" method="post"
                  action="{{ safe_route('cms.post.create') }}" data-after-success="refresh">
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
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>نوع مقاله</label>
                                    <select name="type">
                                        @foreach(\App\Modules\CMS\Enums\PostType::cases() as $postType)
                                            <option value="{{ $postType->value }}"
                                                    @if($postType->value == old('type')) selected="selected" @endif>{{ $postType->toPersian() }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>دسته‌بندی اصلی</label>
                                    <select name="main_category" class="select2">
                                        <option value="" selected="selected">انتخاب کنید</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="input-group">
                                    <label>سایر دسته‌بندی ها</label>
                                    <select name="categories[]" class="select2" multiple>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}"
                                                    @if(!empty(old('category')) && in_array($category->id,old('category'))) selected="selected" @endif>{{ $category->name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="input-group">
                                    <label>برچسب ها</label>
                                    <select name="tags[]" class="select2" multiple>
                                        <option></option>
                                        @foreach($tags as $tag)
                                            <option value="{{ $tag->id }}"
                                                    @if(!empty(old('tag')) && in_array($tag, old('tag'))) selected="selected" @endif>{{ $tag->name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3 align-items-center">
                            <div class="col-sm-7">
                                <div class="input-group">
                                    <label>نویسنده</label>
                                    {{--                                    <select name="author_id" id="" class="select2">--}}
                                    {{--                                        @foreach($authors as $author)--}}
                                    {{--                                            <option value="{{ $author->id }}"--}}
                                    {{--                                                    @if($author->id == $currentUser->id) selected="selected" @endif>{{ $author->display_name }}</option>--}}
                                    {{--                                        @endforeach--}}
                                    {{--                                    </select>--}}
                                    <select name="author_id" class="select2_user_avatar"></select>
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
                        <div class="line-separator">
                            این مقاله برای کدام پرسونا مناسب است؟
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
                                        <p class="text">{{ strip_tags($persona->description) }}</p>
                                        <input class="hide" type="checkbox" name="persona_ids[]"
                                               value="{{ $persona->id }}"
                                               @if(!empty(old('persona_ids')) && in_array($persona->id, old('persona_ids'))) checked="checked" @endif>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="col-12 text-center mb-3">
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
    @include('Script::ckeditor')
    @include('Script::date-picker')
    <x-select2-user-avatar :users="$authors" class="select2_user_avatar"></x-select2-user-avatar>
@endsection
