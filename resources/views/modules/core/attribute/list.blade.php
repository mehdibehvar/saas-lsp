@extends('layouts.base')
@section('title', 'ویژگی ها')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('shop.product.list')=>'محصولات','ویژگی ها'])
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
                            ویژگی‌های
                            {{ $category->name_fa }}
                        </span>
                    </div>
                </a>
                @include('Component::search-box', ['parent_class' => 'item py-0 me-auto','input_class' => 'start'])
                <div class="col-lg-2 col-sm-2 col-2 px-2">
                    <a class="btn-success w-100 sm" href="#" data-jsc="modal#createCommunity">
                        <i class="icon si-plus-square-r"></i>
                        افزودن ویژگی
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

@section('footer')
    <script type="module">
        $(document).on('submit', '.search-js', function (e) {
            e.preventDefault();
        });
        $(document).on('keyup', '.search-js input[name=s]', function (e) {
            e.preventDefault();
            let _this = $(this),
                searchKey = _this.val();

            if (searchKey == '') {
                $('.content .padding-x > .nestable').show();
                $('.content .nestable').removeClass('active').removeClass('active-nestable');
                return;
            }

            let elements = $('.nestable > .list-row .scrollable div:first-child .title:contains("' + searchKey + '")')
                .parent().parent().parent().parent().parent();

            $('.content > .padding-x > .nestable').hide();
            $('.content .nestable').removeClass('active').removeClass('active-nestable');
            $.each(elements, function (index, item) {
                let _item = $(item);
                let id = _item.data('id').toString();

                if (id.length <= 2) {
                    $('.nestable[data-id=' + id + ']').show()
                }

                while (id.length > 2) {
                    id = id.substring(0, id.length - 2);
                    item = $('.nestable[data-id=' + id + ']');
                    item.addClass('active');
                    item.addClass('active-nestable');
                    if (id.length <= 2) {
                        item.show();
                    }
                    let listItem = item.find('> .nestable');
                    listItem.addClass('active');
                }
            });
        });
    </script>
@endsection
