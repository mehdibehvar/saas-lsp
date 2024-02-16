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
                <div class="col-xl-3 col-lg-3 col-sm-1 col-2">
                    <select name="category" class="select2-template" id="category_filter" data-placeholder="دسته بندی"
                            data-template="categories"
                            data-ajax-url="{{route('core.term.list',['type'=>'category','module'=>'shop'])}}">
                        @isset($category)
                            <option value="{{$category->id}}">{{$category->name_fa}}</option>
                        @endisset
                    </select>
                </div>
                <div class="col-10 d-flex d-sm-none">
                    <button class="btn-circle sm si-filter-2 filter-btn">فیلتر</button>
                </div>
                <div class="col-xl-2 col-lg-3 col-sm-4 col-5 d-none d-sm-inline filter-content me-auto">
                    <a class="btn-success sm w-100" href="#" data-jsc="modal#createCommunity">افزودن</a>
                </div>
            </div>
            <div class="content">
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
    <script type="module">
        $("#category_filter").on('select2:select', function (e) {
            let id = e.params.data.id;
            let href = new URL(window.location.href);
            href.searchParams.set('category', id);
            window.location.href = href.toString();
        });
        $('#start').click(function() {
            let id = $('#category_id').val();
            window.location.href = `/shop/product/new-add-product?category_id=${id}`;
        });
    </script>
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
