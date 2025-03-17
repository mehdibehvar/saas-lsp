@extends('layouts.base')
@section('title', 'مقالات')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['مقالات'])
    @endcomponent
@endsection
@php
    use \App\Modules\CMS\Enums\PostType;
@endphp
@section('content')
    <div class="dash-content" id="app">
        <section>
            <div class="header p-0 card-info sticky-header" style="overflow: unset;">
                <a href="{{ safe_route('cms.post.list') }}"
                    class="item
                 @if (empty(request()->get('type')) || is_null(\App\Modules\CMS\Enums\PostType::tryFrom(request()->get('type')))) active @endif">
                    <i class="icon si-chart-bar"></i>
                    <div class="text">
                        <span class="title">مقالات</span>
                    </div>
                </a>
                <a href="{{ safe_route('cms.post.list', ['type' => PostType::Page->value]) }}"
                    class="item @if (request()->get('type') == PostType::Page->value) active @endif">
                    <i class="icon si-note-text"></i>
                    <div class="text">
                        <span class="title">برگه‌ها</span>
                    </div>
                </a>
                <a href="{{ safe_route('cms.post.list', ['type' => PostType::Story->value]) }}"
                    class="item @if (request()->get('type') == PostType::Story->value) active @endif">
                    <i class="icon {{ PostType::Story->icon() }}"></i>
                    <div class="text">
                        <span class="title">{{ PostType::Story->toPersian() }}</span>
                    </div>
                </a>
                <a href="{{ safe_route('cms.post.list', ['type' => PostType::Landing->value]) }}"
                    class="item @if (request()->get('type') == PostType::Landing->value) active @endif">
                    <i class="icon {{ PostType::Landing->icon() }}"></i>
                    <div class="text">
                        <span class="title">{{ PostType::Landing->toPersian() }}</span>
                    </div>
                </a>
                <a href="{{ safe_route('cms.content.calendar.list') }}" class="item">
                    <i class="icon si-calendar-note"></i>
                    <div class="text">
                        <span class="title">تقویم محتوا</span>
                    </div>
                </a>
                @include('Component::search-box', [
                    'parent_class' => 'item py-0 me-auto',
                    'input_class' => 'start',
                ])
                <div class="d-flex gap-3 mx-4 align-items-center">
                    <div class="dropdown left rtl">
                        <button class="btn btn-success sm m-1">
                            افزودن
                            <i class="si-arrow-bottom-r"></i>
                        </button>
                        <div class="menu md p-2 gap-2">
                            @foreach (\App\Modules\CMS\Enums\PostType::cases() as $case)
                                <a href="{{ safe_route('cms.post.add', ['type' => $case->value]) }}"
                                    class="btn sm justify-content-between">
                                    {{ $case->toPersian() }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <!--مقالات-->
            <div class="content tab-content active">
                <div class="row row-fix-m align-items-center pb-4">
                    <div class="col-8">
                        <div class="list-separator sm responsive">
                            <a class="fa-number @if (empty(request()->get('status')) or request()->get('status') == 'all') current @endif"
                                href="{{ request()->fullUrlWithQuery(['status' => 'all']) }}">
                                همه
                                <span>({{ $allPostsCount->sum() }})</span>
                            </a>
                            <a class="fa-number @if (request()->get('status') == 'draft') current @endif"
                                href="{{ request()->fullUrlWithQuery(['status' => 'draft']) }}">
                                پیش‌نویس
                                <span>({{ $postsCount['draft'] ?? '۰' }})</span>
                            </a>
                            <a class="fa-number @if (request()->get('status') == 'pending') current @endif"
                                href="{{ request()->fullUrlWithQuery(['status' => 'pending']) }}">
                                در انتظار تایید
                                <span>({{ $postsCount['pending'] ?? '۰' }})</span>
                            </a>
                            <a class="fa-number @if (request()->get('status') == 'verified') current @endif"
                                href="{{ request()->fullUrlWithQuery(['status' => 'verified']) }}">
                                تایید شده
                                <span>({{ $postsCount['verified'] ?? '۰' }})</span>
                            </a>
                            <a class="fa-number @if (request()->get('status') == 'verified-without-thumbnail') current @endif"
                                href="{{ request()->fullUrlWithQuery(['status' => 'verified-without-thumbnail']) }}">
                                تایید شده بدون تامبنیل
                                <span>({{ $postsCount['withoutThumbnail'] ?? '۰' }})</span>
                            </a>
                            <a class="fa-number @if (request()->get('status') == 'published') current @endif"
                                href="{{ request()->fullUrlWithQuery(['status' => 'published']) }}">
                                منتشر‌شده
                                <span>({{ $postsCount['published'] ?? '۰' }})</span>
                            </a>
                            <a class="fa-number @if (request()->get('status') == 'archived') current @endif"
                                href="{{ request()->fullUrlWithQuery(['status' => 'archived']) }}">
                                آرشیو‌شده
                                <span>({{ $postsCount['archived'] ?? '۰' }})</span>
                            </a>
                            <a class="fa-number @if (request()->get('status') == 'trash') current @endif"
                                href="{{ request()->fullUrlWithQuery(['status' => 'trash']) }}">
                                زباله‌دان
                                <span>({{ $postsCount['trash'] ?? '۰' }})</span>
                            </a>
                        </div>
                    </div>
                    <form id="category-filter" action="{{ request()->fullUrl() }}" method="get"
                        class="col-4 d-flex flex-row me-auto justify-content-end">
                        <input type="hidden" name="status" value="{{ request()->get('status') }}">
                        <input type="hidden" name="s" value="{{ request()->get('s') }}">
                        <input type="hidden" name="type" value="{{ request()->get('type') }}">
                        <div class="col-8" style="width:240px">
                            <select name="category" class="sm select2" data-placeholder="دسته بندی">
                                <option value="0">همه دسته‌ها</option>
                                @relativeInclude('partials._categories-filter', [
                                    'categories' => $categories->where('parent_id', null),
                                    'allCategories' => $categories,
                                ])
                            </select>
                        </div>
                    </form>
                </div>
                <div class="row mx-0">
                    <div class="col overflow-x-scroll px-0">
                        <div class="list-row head">
                            <div class="content align-items-center">
                                <div class="list-col flex-grow-1">
                                    <span class="title">عنوان</span>
                                </div>
                                <div class="list-col sm">
                                    <span class="title">نویسنده</span>
                                </div>
                                <div class="list-col sm">
                                    <span class="title">دسته‌بندی</span>
                                </div>
                                <div class="list-col sm">
                                    <span class="title">وضعیت</span>
                                </div>
                                <div class="list-col xs align-items-center">
                                    <span class="title">آمار</span>
                                </div>
                                <div class="list-col xs align-items-end ps-2 ms-0">
                                    <span class="title">سئو</span>
                                </div>
                            </div>
                        </div>
                        @foreach ($posts as $post)
                            @relativeInclude('partials._post-item', ['post' => $post])
                        @endforeach
                    </div>
                </div>
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $posts->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('modal')
    @relativeInclude('partials.post-delete-modal')
@endsection
@section('footer')
    @include('Script::date-picker')
    <script>
        // submit category filter form on change
        document.addEventListener('DOMContentLoaded', function() {
            const categorySelect = document.querySelector('select[name="category"]');
            if (categorySelect) {
                $(document).on('change', 'select[name="category"]', function(e) {
                    document.getElementById('category-filter').submit();
                });
            }
        });
    </script>
@endsection
