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
            <div class="header row">
                <div class="col-lg-2 col-sm-6 right">
                    @include('Component::search-box', ['parent_class' => 'col-12','input_class' => ''])
                </div>

                <div class="col-lg-2 col-sm-6 right">
                    <select name="" id="">
                        <option value=""></option>
                    </select>
                </div>

                <a href="{{ route('portfolio.add') }}" class="btn btn-success left sm ml-5">
                    <i class="si-plus-r"></i>
                    افزودن پروژه
                </a>

                <a href="{{ route('core.attribute.list', ['entity' =>'portfolio', 'template' => 'attribute']) }}" class="btn btn-success left sm">
                    <i class="si-plus-r"></i>
                    افزودن ویژگی
                </a>
            </div>
            <div class="content">
                @forelse($portfolios as $portfolio)
                    @relativeInclude('partials._portfolio-item', ['portfolio' => $portfolio])
                @empty
                    <div class="padding-x">
                        آیتمی یافت نشد!
                    </div>
                @endforelse
            </div>
            <div class="row row-fix-m">
                <div class="col-12 pt-4">
                    {{ $portfolios->appends(request()->all())->links('Component::pagination') }}
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
@endsection
