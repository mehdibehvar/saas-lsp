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
                    @foreach(\App\Modules\LMS\Product\Enums\ProductType::listMenuHeader($productTypeCounts) as $menu)
                        @if($menu['name_en'] === 'other')
                            <div class="dropdown rtl">
                                <div class="d-flex gap-2 item cursor-pointer">
                                    <span class="title">{{$menu['name_fa']}}</span>
                                    <div
                                            class="bg-primary border-radius-50 p-3 text-white d-flex align-items-center justify-content-center"
                                            style="width: 20px;height:20px">{{$menu['count'] }}
                                    </div>
                                </div>
                                <div class="menu md p-2 gap-2">
                                    @foreach($menu['children'] as $children)
                                        <a href="{{ safe_route('lms.product.list',["type"=> $children['value']]) }}"
                                           class="item {{request('type') == $children['value'] ? 'active':''}}">
                                            <div class="d-flex gap-2">
                                                <span class="title">{{$children['name_fa']}}</span>
                                                <div
                                                        class="bg-primary border-radius-50 p-3 text-white d-flex align-items-center justify-content-center"
                                                        style="width: 20px;height:20px">{{($productTypeCounts[$children['name_en']] ?? 0) }}
                                                </div>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <a href="{{ safe_route('lms.product.list',["type"=> $menu['value']]) }}"
                               class="item {{request('type') == $menu['value'] ? 'active':''}}">
                                <div class="d-flex gap-2">
                                    <span class="title">{{$menu['name_fa']}}</span>
                                    <div
                                            class="bg-primary border-radius-50 p-3 text-white d-flex align-items-center justify-content-center"
                                            style="width: 20px;height:20px">{{($productTypeCounts[$menu['name_en']] ?? 0) }}
                                    </div>
                                </div>
                            </a>
                        @endif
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
                            @foreach(\App\Modules\LMS\Product\Enums\ProductType::listMenuAdd() as $type)
                                <a href="{{ safe_route('lms.product.add',['type'=>$type['value']]) }}"
                                   class="btn sm justify-content-between"
                                >
                                    {{ $type['name_fa'] }}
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
@endsection
@section('footer')
    @include('Script::date-picker')
    <script src="{{ Vite::asset('resources/assets/js/pages/lms/lms-product-list.js')}}" type="module"></script>
@endsection
