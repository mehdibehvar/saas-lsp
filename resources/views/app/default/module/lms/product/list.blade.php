@extends('app.default.layout.base')
@section('title', 'لیست محصولات')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('app.default.components.general.search-box', ['parent_class' => 'col-xl-3 col-lg-3 col-sm-1 col-2 text-start','input_class' => ''])

                <div class="col-10 d-flex d-sm-none">
                    <button class="btn-circle sm si-filter-2 filter-btn"></button>
                </div>
                <div class="col-xl-2 col-lg-3 col-sm-4 col-5 me-auto d-none d-sm-inline filter-content">
                    <a href="{{ route('lms-product-add') }}" class="btn-success sm w-100 float-start">
                        <i class="si-plus-r icon"></i>
                        افزودن <span class="d-none d-sm-inline-flex">محصول</span>
                    </a>
                </div>
                <div class="col-xl-2 col-lg-3 col-sm-4 col-7 d-none d-sm-inline filter-content">
                    <select class="select-js-header"></select>
                </div>
            </div>
            <div class="content">
                @for($i=1;$i<=9;$i++)
                    @include('app.default.module.lms.product.partials._product-item')
                @endfor
            </div>
        </section>
    </div>
@endsection
@section('footer')
    @include('app.default/scripts/magic-suggest')
    @include('app.default/scripts/date-picker')
    <script>
        $('.select-js-header').magicSuggest({
            placeholder: 'تایپ کنید...',
            cls: 'select-js w-100 sm'
        });
    </script>
@endsection
