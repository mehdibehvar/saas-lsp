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
            <div class="header p-0 card-info sticky-header">
                <a href="{{ safe_route('shop.product.list', ['has_inventory'=>true,'s'=> request('s'),'category'=> request('category')]) }}"
                   class="item {{request('has_inventory') == "1" ? 'active':''}}">
                    <div class="text">
                        <span class="title">موجود</span>
                    </div>
                </a>
                <a href="{{ safe_route('shop.product.list', ['has_inventory'=>false,'s'=> request('s'),'category'=> request('category')]) }}"
                   class="item {{request('has_inventory',true) == "0" ? 'active':''}}">
                    <div class="text">
                        <span class="title">ناموجود</span>
                    </div>
                </a>
            </div>
            <div class="header row pt-0">
                @include('Component::search-box', ['parent_class' => 'col-xl-3 col-lg-3 col-sm-1 col-2 text-start','input_class' => ''])
                <div class="col-lg-4 col-sm-1 col-2 d-flex align-items-center justify-content-center">
                    <select name="category" class="select2-template sm" id="category_filter"
                            data-placeholder="دسته بندی"
                            data-template="categories"
                            data-ajax-url="{{safe_route('core.term.list',['type'=>'category','module'=>'shop'])}}">
                        @isset($category)
                            <option value="{{$category->id}}">{{$category->name_fa}}</option>
                        @endisset
                    </select>
                    <div class="mx-2">
                        <a class="btn-info sm w-100"
                           href="{{safe_route('shop.product.list',['has_inventory'=>request('has_inventory',true)])}}">حذف
                            فیلتر</a>
                    </div>
                </div>
                <div class="col-xl-2 col-lg-3 col-sm-4 col-5 d-none d-sm-inline filter-content me-auto">
                    <a class="btn-success sm w-100" href="#" data-jsc="modal#createCommunity">افزودن</a>
                </div>
            </div>
            <div class="content tab-content active">
                @forelse($products as $product)
                    @relativeInclude('partials._product-item',['product'=> $product])
                @empty
                @endforelse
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
    <script src="{{ Vite::asset('resources/assets/js/pages/shop-product-list.js')}}" type="module"></script>
    @include('Script::ziggy')
@endsection

@section('modals')
    @include('Component::action-modal')
    <div class="modal stable md" id="createCommunity">
        <div class="card">
            <div class="header">
                <i class="icon si-plus-square"></i>
                <span>افزودن</span>
                <i class="close si-cross-r"></i>
            </div>
            <div class="content">
                @relativeInclude('partials._product-category-form')
            </div>
        </div>
    </div>
@endsection
