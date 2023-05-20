@extends('layouts.base')
@section('title', 'مقالات')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <a href="{{ route('cms.post.list') }}" class="item
                 @if(empty(request()->get('type')) || is_null(\App\Modules\CMS\Enums\PostType::tryFrom(request()->get('type')))) active @endif">
                    <i class="icon si-chart-bar"></i>
                    <div class="text">
                        <span class="title">مقالات</span>
                    </div>
                </a>
                <a href="{{ route('cms.post.list', ['type' => 'page']) }}"
                   class="item @if(request()->get('type') == 'page') active @endif">
                    <i class="icon si-note-text"></i>
                    <div class="text">
                        <span class="title">برگه‌ها</span>
                    </div>
                </a>
                <a href="{{ route('cms.content.calendar.list') }}" class="item">
                    <i class="icon si-calendar-note"></i>
                    <div class="text">
                        <span class="title">تقویم محتوا</span>
                    </div>
                </a>
                @include('Component::search-box', ['parent_class' => 'item py-0 me-auto','input_class' => 'start'])
            </div>
            <!--مقالات-->
            <div class="content tab-content active">
                <div class="row row-fix-m align-items-center pb-4">
                    <div class="col-xxl-8">
                        <div class="list-separator sm responsive">
                            <a class="fa-number @if(empty(request()->get('status')) or request()->get('status') == 'all') current
                               @endif" href="{{ request()->fullUrlWithQuery(['status' => 'all']) }}">
                                همه
                                <span>({{ $allPostsCount->sum() }})</span>
                            </a>
                            <a class="fa-number @if(request()->get('status') == 'draft') current
                               @endif"  href="{{ request()->fullUrlWithQuery(['status' => 'draft']) }}">
                                پیش‌نویس
                                <span>({{ $postsCount['draft'] ?? '۰' }})</span>
                            </a>
                            <a class="fa-number @if(request()->get('status') == 'pending') current
                               @endif"  href="{{ request()->fullUrlWithQuery(['status' => 'pending']) }}">
                                در انتظار تایید
                                <span>({{ $postsCount['pending'] ?? '۰' }})</span>
                            </a>
                            <a class="fa-number @if(request()->get('status') == 'verified') current
                               @endif" href="{{ request()->fullUrlWithQuery(['status' => 'verified']) }}">
                                تایید شده
                                <span>({{ $postsCount['verified'] ?? '۰' }})</span>
                            </a>
                            <a class="fa-number @if(request()->get('status') == 'published') current
                               @endif" href="{{ request()->fullUrlWithQuery(['status' => 'published']) }}">
                                منتشر‌شده
                                <span>({{ $postsCount['published'] ?? '۰' }})</span>
                            </a>
                            <a class="fa-number @if(request()->get('status') == 'archived') current
                               @endif"  href="{{ request()->fullUrlWithQuery(['status' => 'archived']) }}">
                                آرشیو‌شده
                                <span>({{ $postsCount['archived'] ?? '۰' }})</span>
                            </a>
                            <a class="fa-number @if(request()->get('status') == 'trash') current
                               @endif"  href="{{ request()->fullUrlWithQuery(['status' => 'trash']) }}">
                                زباله‌دان
                                <span>({{ $postsCount['trash'] ?? '۰' }})</span>
                            </a>
                        </div>
                    </div>
                    <div class="col-xxl-4 d-none d-xxl-flex">
                        {{ $posts->appends(request()->all())->links('Component::pagination') }}
                    </div>
                    <div class="col-xl-2 col-lg-3 col-sm-4 col-6">
                        <a href="{{route('cms.post.add')}}" class="btn-success sm w-100">
                            <i class="si-plus-r"></i>
                            افزودن
                        </a>
                    </div>
                    <div class="col-6 d-flex d-md-none me-auto ltr">
                        <button class="btn-circle sm si-filter-2 filter-btn"></button>
                    </div>
                    <div class="col-xl-2 col-lg-3 col-sm-6 col-9 d-none d-md-flex filter-content">
                        <select name="" id="" class="sm">
                            <option value="-1">کارهای دسته‌جمعی</option>
                            <option value="delete">پاک کردن</option>
                        </select>
                    </div>
                    <div class="col-xl-1 col-lg-3 col-sm-6 col-3 d-none d-md-flex filter-content">
                        <button class="w-100 sm btn-outline-danger">اجرا</button>
                    </div>
                    <form action="{{ request()->fullUrl() }}" method="get"
                          class="col-xl-4 col-md-4 col-6 d-none d-md-flex filter-content">
                        <input type="hidden" name="status" value="{{ request()->get('status') }}">
                        <input type="hidden" name="s" value="{{ request()->get('s') }}">
                        <input type="hidden" name="type" value="{{ request()->get('type') }}">
                        <div class="d-none d-md-flex filter-content">
                            <select name="category" class="sm">
                                <option value="">همه دسته‌ها</option>
                                @relativeInclude('partials._categories-filter', [
                                'categories' => $categories->where('parent_id', null),
                                'allCategories' => $categories
                                ])
                            </select>
                        </div>
                        <div class="d-none d-md-flex filter-content me-3">
                            <button class="w-100 sm btn-outline-danger">صافی</button>
                        </div>
                    </form>
                </div>
                <div class="row mx-0">
                    <div class="col overflow-x-scroll px-0">
                        <div class="list-row head">
                            <div class="content align-items-center">
                                <input type="checkbox" name="" class="ms-4">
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
                                    <span class="title">نظرات</span>
                                </div>
                                <div class="list-col xs align-items-end ps-2 ms-0">
                                    <span class="title">سئو</span>
                                </div>
                            </div>
                        </div>
                        @foreach($posts as $post)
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
    @include('Script::magic-suggest')
    @include('Script::date-picker')
@endsection
