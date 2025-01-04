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
            <div class="row header p-0 card-info sticky-header">
                <div class="col-lg-6">
                <a href="{{ safe_route('cms.series.list', ['module' => request()->get('module')]) }}" class="item active">
                    <i class="icon si-stack-r"></i>
                    <div class="text">
                        <span class="title">سری
                            {{ $series->title_fa }}
                            ({{ $posts->count() }} مقاله)
                        </span>
                    </div>
                </a>
                </div>
                <div class="col-lg-6 p-4 py-0 me-auto md w-fit--sm w-40">
                    <form class="input-group sm" enctype="multipart/form-data" data-after-success="refresh"
                        data-jsc="ajax-form" action="{{ safe_route('cms.api.admin.v3.posts-series.store') }}"
                        method="post">
                        @csrf
                        <select id="post_id" name="post_id" class="select2-standard "
                            data-placeholder="جستوجو و افزودن مقاله"
                            data-ajax_url="{{ safe_route('cms.post.getForSelect') }}">
                        </select>
                        <input type="hidden" name="series_id" value="{{ $series->id }}">
                        <button class="btn-success sm" type="submit">
                            <i class="si-plus-r"></i>
                            افزودن
                        </button>
                    </form>
                </div>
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
