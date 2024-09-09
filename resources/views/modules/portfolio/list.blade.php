@extends('layouts.base')
@section('title', 'پروژه ها')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['پروژه ها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row flex-column-reverse flex-md-row">
                <div class="col-md-8 d-none d-md-inline filter-content">
                    <form class="row g-1" action="{{ request()->url() }}" method="get">
                        <div class="col-sm-4">
                            <input type="text" name="s" placeholder="جستجو کنید..."
                                   value="{{ request()->get('s') }}">
                        </div>

                        <div class="col-sm-3 col-5">
                            <select name="category" class="select2">
                                <option value="">انتخاب کنید ...</option>
                                @foreach($transformer['categories'] as $category)
                                    <option
                                        value="{{ $category->id }}" {{ request()->get('category') == $category->id ? 'selected' : '' }}>{{ $category->name_fa }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-2 d-flex justify-content-md-start justify-content-end">
                            <button class="sm si-filter-2"></button>
                        </div>
                    </form>
                </div>

                <div class="col-md-4 ltr me-auto d-flex">
                    <div class="dropdown left rtl d-block" style="background:unset">
                        <button class="btn btn-success sm m-1">
                            افزودن پروژه
                            <i class="si-arrow-bottom-r"></i>
                        </button>
                        <div class="menu md p-2 gap-2">
                            @foreach($transformer['categories'] as $category)
                                <a href="{{ safe_route('portfolio.add',['category_id'=>$category->id]) }}"
                                   class="btn sm justify-content-between"
                                >
                                    {{ $category->name_fa }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="content">
                @forelse($transformer['portfolios'] as $portfolio)
                    @relativeInclude('partials._portfolio-item', ['portfolio' => $portfolio])
                @empty
                    <div class="padding-x">
                        آیتمی یافت نشد!
                    </div>
                @endforelse
            </div>
            <div class="row row-fix-m">
                <div class="col-12 pt-4">
                    {{ $transformer['portfolios']->appends(request()->all())->links('Component::pagination') }}
                </div>
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @include('Component::action-modal')
@endsection
