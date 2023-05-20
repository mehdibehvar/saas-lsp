@extends('layouts.base')
@section('title', 'لیست محصولات')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('Component::search-box', ['parent_class' => 'col-xl-3 col-lg-3 col-sm-1 col-2 text-start','input_class' => ''])

                <div class="col-10 d-flex d-sm-none">
                    <button class="btn-circle sm si-filter-2 filter-btn"></button>
                </div>
                <div class="col-xl-2 col-lg-3 col-sm-4 col-5 d-none d-sm-inline filter-content me-auto">
                    <a href="{{ route('shop.product.add') }}" class="btn-success sm w-100 float-start">
                        <i class="si-plus-r icon"></i>
                        افزودن
                    </a>
                </div>
            </div>
            <div class="content">
                {{--@forelse($products as $product)
                    @relativeInclude('partials._product-item',['product'=> $product])
                @empty
                @endforelse--}}
            </div>
            <div class="row row-fix-m">
                <div class="col-12 pt-4">
                    {{ $products->appends(request()->all())->links('Component::pagination') }}
                </div>
            </div>
        </section>
    </div>
@endsection
@section('footer')
    @include('Script::magic-suggest')
    <script>
        $('.select-js-header').magicSuggest({
            placeholder: 'تایپ کنید...',
            cls: 'select-js w-100 sm'
        });
    </script>
@endsection
