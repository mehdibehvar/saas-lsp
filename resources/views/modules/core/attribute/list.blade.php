@extends('layouts.base')
@section('title', "$pageTitle ها")
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('shop.product.list')=>'محصولات',"$pageTitle ها"])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <a class="item active">
                    <i class="icon si-filter-2"></i>
                    <div class="text">
                        <span class="title">
                            {{$pageTitle}}های
                            {{ $category->name_fa }}
                        </span>
                    </div>
                </a>
                @include('Component::search-box', ['parent_class' => 'item py-0 me-auto','input_class' => 'start'])
                <div class="col-lg-2 col-sm-2 col-2 px-2">
                    <a class="btn-success w-100 sm" href="#" data-jsc="modal#createCommunity">
                        <i class="icon si-plus-square-r"></i>
                        افزودن {{$pageTitle}}
                        </a>
                </div>
            </div>
            <div class="content">
                <div class="padding-x">
                    @if($attributes->count() > 0)
                        @foreach($attributes as $attribute)
                            @relativeInclude('partials._attribute-item', ['attribute' => $attribute])
                        @endforeach
                    @else
                    <span class="mt-5">
                        آیتمی یافت نشد!
                    </span>
                    @endif
                </div>
            </div>
            <div class="row row-fix-m">
                <div class="col-12 pt-4">
                    {{ $attributes->appends(request()->all())->links('Component::pagination') }}
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
    <div class="modal stable lg" id="createCommunity">
        <div class="card">
            <div class="header">
                <i class="icon si-plus-square"></i>
                <span>افزودن</span>
                <i class="close si-cross-r"></i>
            </div>
            <div class="content">
                @relativeInclude('partials._attribute-form', ['attribute' => null])
            </div>
        </div>
    </div>
@endsection

