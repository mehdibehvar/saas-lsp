@extends('layouts.base')
@section('title', 'نظرات')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['نظرات'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-comment-text"></i>
                    <div class="text">
                        <span class="title">نظرات</span>
                    </div>
                </div>

                @include('Component::search-box', ['parent_class' => 'item py-0 me-auto','input_class' => 'start'])
            </div>
            <div class="content">
                <div class="row row-fix-m pb-1 pb-md-4 align-items-center">
                    <div class="col-lg-7 col-10">
                        <div class="list-separator sm responsive">
                            <a class="fa-number @if(empty(request()->get('status'))) current
                               @endif "
                               href="{{ safe_route('core.comment.list', ['et' => request()->get('et'), 'ei' => request()->get('ei'), 'menu' => request()->get('menu')]) }}">
                                همه
                                <span>({{ $allCommentsCount->sum() }})</span>
                            </a>
                            <a class="fa-number @if(request()->get('status') == 'mine') current
                               @endif "
                               href="{{ request()->fullUrlWithQuery(['status' => 'mine', 'menu' => request()->get('menu')]) }}">
                                نظرات من
                                <span>({{ $currentUserCommentCounts ?? '0' }})</span>
                            </a>
                            <a class="fa-number @if(request()->get('status') == 'pending') current
                               @endif "
                               href="{{ request()->fullUrlWithQuery(['status' => 'pending', 'menu' => request()->get('menu')]) }}">
                                در انتظار تایید
                                <span>({{ $commentsCount['pending'] ?? '0' }})</span>
                            </a>
                            <a class="fa-number @if(request()->get('status') == 'approved') current
                               @endif "
                               href="{{ request()->fullUrlWithQuery(['status' => 'approved', 'menu' => request()->get('menu')]) }}">
                                تاییدشده
                                <span>({{ $commentsCount['approved'] ?? '0' }})</span>
                            </a>
                            <a class="fa-number @if(request()->get('status') == 'spam') current
                               @endif "
                               href="{{ request()->fullUrlWithQuery(['status' => 'spam', 'menu' => request()->get('menu')]) }}">
                                جفنگ
                                <span>({{ $commentsCount['spam'] ?? '0' }})</span>
                            </a>
                            <a class="fa-number @if(request()->get('status') == 'trash') current
                               @endif "
                               href="{{ request()->fullUrlWithQuery(['status' => 'trash', 'menu' => request()->get('menu')]) }}">
                                زباله‌دان
                                <span>({{ $commentsCount['trash'] ?? '0' }})</span>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-5 me-auto d-none d-lg-flex">
                        {{ $paginateComments->appends(request()->all())->links('Component::pagination') }}
                    </div>
                    <div class="col-2 d-flex d-lg-none me-auto ltr">
                        <button class="btn-circle sm si-filter-2 filter-btn"></button>
                    </div>
                    {{--                    <div class="col-xl-2 col-lg-3 col-sm-4 col-9 d-none d-lg-flex filter-content">--}}
                    {{--                        <select name="" id="" class="sm">--}}
                    {{--                            <option value="-1">کارهای دسته‌جمعی</option>--}}
                    {{--                            <option value="delete">پاک کردن</option>--}}
                    {{--                        </select>--}}
                    {{--                    </div>--}}
                    {{--                    <div class="col-xl-1 col-sm-2 col-3 d-none d-lg-flex filter-content">--}}
                    {{--                        <button class="w-100 sm btn-outline-danger">اجرا</button>--}}
                    {{--                    </div>--}}
                </div>
                <div class="list-row head">
                    <div class="content align-items-center">
                        {{--                        <input type="checkbox" name="" class="ms-4">--}}

                        <i class="avatar lg icon si-comment-text op-0 d-none d-sm-flex"></i>
                        <div class="list-col md">
                            <span class="title">نویسنده</span>
                        </div>
                        <div class="list-col flex-grow-1">
                            <span class="title">دیدگاه</span>
                        </div>
                    </div>
                </div>
                @foreach($paginateComments as $comment)
                    @relativeInclude('partials._comment-item', ['comment' => $comment])
                @endforeach
                <div class="row row-fix-m pt-4">
                    {{--                    <div class="col-lg-3 col-md-4 col-8">--}}
                    {{--                        <select name="" id="" class="sm">--}}
                    {{--                            <option value="-1">کارهای دسته‌جمعی</option>--}}
                    {{--                            <option value="delete">پاک کردن</option>--}}
                    {{--                        </select>--}}
                    {{--                    </div>--}}
                    {{--                    <div class="col-lg-1 col-md-2 col-4">--}}
                    {{--                        <button class="w-100 sm btn-outline-danger">اجرا</button>--}}
                    {{--                    </div>--}}
                    <div class="col-lg-8 col-md-6">
                        {{ $paginateComments->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('footer')
@endsection
