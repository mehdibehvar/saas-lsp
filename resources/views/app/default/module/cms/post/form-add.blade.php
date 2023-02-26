@extends('app.default.layout.base')
@section('title', 'افزودن مقاله')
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
                  action="{{ route('cms.post.create') }}" data-after-success="refresh">
                @csrf
                <div class="col-12">
                    <div class="ajax-response"></div>
                </div>
                <div class="row justify-content-center pt-2 pt-sm-4 pt-lg-5">
                    <div class="col-xl-7 col-lg-9">
                        <div class="row align-items-center">
                            <div class="col-12">
                                <div class="input">
                                    <input type="text" name="title" value="{{ old('title') ?? '' }}">
                                    <label>عنوان</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input ltr">
                                    <input type="text" name="slug" value="{{ old('slug') ?? '' }}">
                                    <label>slug</label>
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
                                    <label>برچسب ها</label>
                                    <select name="tags" class="select-js-tag">
                                        @foreach($tags as $tag)
                                            <option value="{{ $tag->id }}"
                                                    @if(!empty(old('tag')) && in_array($tag, old('tag'))) selected="selected" @endif>{{ $tag->name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>دسته‌بندی</label>
                                    <select name="categories" class="select-js-category">
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}"
                                                    @if(!empty(old('category')) && in_array($category->id,old('category'))) selected="selected" @endif>{{ $category->name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>دسته‌بندی اصلی</label>
                                    <select name="main_category" class="select-js-main-category">
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}"
                                                    @if(!empty(old('main_category')) && in_array($category->id,old('main_category'))) selected="selected" @endif>{{ $category->name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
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
                                                 src="{{ url($persona->image ?? '') }}" alt="">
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
                            <div class="col-sm-6">
                                <div class="input">
                                    <input type="text" class="datepicker ltr" name="deadline"
                                           value="{{ old('deadline') ?? '' }}">
                                    <label>ددلاین پروژه</label>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>نویسنده مقاله</label>
                                    <select name="author_id" id="" class="select-js-author">
                                        @foreach($authors as $author)
                                            <option value="{{ $author->id }}"
                                                    @if($author->id == old('author_id')) selected="selected" @endif>{{ $author->display_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 mb-3">
                                <div class="editor" name="note" placeholder="نکات مهم برای نویسنده مقاله"></div>
                                <textarea name="note" id="" cols="30" rows="5">{{ old('note') ?? '' }}</textarea>
                            </div>
                            <div class="col-12 text-center">
                                <button type="submit" class="btn-primary px-5">ایجاد مقاله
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
    @include('AppScript::date-picker')
    <script>
        $('.select-js-category').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
        });
        $('.select-js-author').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
            maxSelection: 1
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
