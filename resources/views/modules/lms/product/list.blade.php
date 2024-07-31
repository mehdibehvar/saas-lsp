@extends('layouts.base')
@section('title', 'لیست محصولات')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['محصولات'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('Component::search-box', ['parent_class' => 'col-xl-3 col-lg-3 col-sm-1 col-2 text-start','input_class' => ''])

                <div class="col-10 d-flex d-sm-none">
                    <button class="btn-circle sm si-filter-2 filter-btn"></button>
                </div>
                <div class="col-xl-2 col-lg-3 col-sm-4 col-5 me-auto d-none d-sm-inline filter-content">
                    <a href="{{ safe_route('lms.product.add') }}" class="btn-success sm w-100 float-start">
                        <i class="si-plus-r icon"></i>
                        افزودن <span class="d-none d-sm-inline-flex">محصول</span>
                    </a>
                </div>
                <div class="col-xl-2 col-lg-3 col-sm-4 col-7 d-none d-sm-inline filter-content">
                    <select class="select2 sm"></select>
                </div>
            </div>
            <div class="content padding-x">
                @foreach($products as $product)
                    @relativeInclude('partials._product-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $products->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>

        </section>
    </div>
@endsection
@section('modals')
    @include('Component::action-modal')
    @relativeInclude('partials._modal-export')
@endsection
@section('footer')
    @include('Script::date-picker')
    <script src="{{ Vite::asset('resources/assets/js/pages/lms/lms-product-list.js')}}" type="module"></script>
@endsection
