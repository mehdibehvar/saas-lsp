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
            <div class="header p-0 card-info sticky-header d-flex justify-content-between" style="overflow:unset;">
                <div class="d-flex">
                    @foreach($menus as $menu)
                        <a href="{{ safe_route('lms.product.list',['type'=> $menu['value']]) }}"
                           class="item {{(int)request('type') === $menu['value'] ? 'active':''}}">
                            <div class="d-flex gap-2">
                                <span class="title">{{$menu['name']}}</span>
                                <div class="xs badge-primary bg-primary-30 rounded me-2"
                                     style="width: 24px;height:24px">{{($menu['count']) }}
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
                <div class="d-flex gap-3 mx-4 align-items-center">
                    @include('Component::search-box', ['parent_class' => 'text-start','input_class' => ''])
                    <div class="dropdown left rtl">
                        <button class="btn btn-success sm m-1">
                            افزودن
                            <i class="si-arrow-bottom-r"></i>
                        </button>
                        <div class="menu md p-2 gap-2">
                            @foreach(\App\Modules\LMS\Product\Enums\ProductType::cases() as $case)
                                <a href="{{ safe_route('lms.product.add',['type'=>$case->value]) }}"
                                   class="btn sm justify-content-between">
                                    {{ $case->toPersian() }}
                                </a>
                            @endforeach
                        </div>
                    </div>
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
    @relativeInclude('partials._modal-embed')
@endsection
@section('footer')
    @include('Script::date-picker')
    <script src="{{ Vite::asset('resources/assets/js/pages/lms/lms-product-list.js')}}" type="module"></script>
    <script src="{{ Vite::asset('resources/assets/js/pages/lms/lms-embed-modal.js') }}" type="module"></script>
@endsection
