@extends('layouts.base')
@section('title', 'سری ' . $series->title_fa)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('cms.series.list') => 'سری‌های محتوایی', $series->title_fa])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <a href="{{ safe_route('cms.series.list', ['module' => request()->get('module')]) }}" class="item active">
                    <i class="icon si-stack-r"></i>
                    <div class="text">
                        <span class="title">سری
                            {{ $series->title_fa }}
                            ({{ $posts->count() }} مقاله)
                        </span>
                    </div>
                </a>
                <form class="item py-0 me-auto md w-100" enctype="multipart/form-data" data-after-success="refresh"
                    data-jsc="ajax-form" action="{{ safe_route('cms.api.admin.v3.posts-series.store') }}" method="post">
                    @csrf
                    <div class="row w-100">
                        <div class="col-6"></div>
                        <div class="col-5">
                            <div class="input-group sm search-box start">
                                <select id="post_id" name="post_id" class="select2-standard md"
                                    data-placeholder="جستوجو و افزودن مقاله"
                                    data-ajax_url="{{ safe_route('cms.post.getForSelect') }}">
                                </select>
                            </div>
                            <input type="hidden" name="series_id" value="{{ $series->id }}">
                        </div>
                        <div class="col-1">
                            <button class="btn-success sm" type="submit">
                                <i class="si-plus-r"></i>
                                افزودن
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="content tab-content active">
                <div class="padding-x sortable-items">
                    @if ($posts->count() > 0)
                        @foreach ($posts as $post)
                            @relativeInclude('partials._series-items', compact('post', 'series'))
                        @endforeach
                    @else
                        آیتمی یافت نشد!
                    @endif
                </div>
            </div>

        </section>
    </div>
@endsection
@section('modals')
    @include('Component::action-modal')
@endsection
