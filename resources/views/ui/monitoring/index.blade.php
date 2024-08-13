@extends('layouts.base')
@section('title', 'مانیتورینگ')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['مانیتورینگ'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header">
                <div class="row g-1 w-100">
                    @include('Component::search-box', ['parent_class' => 'col-xl-2-5 col-lg-4 col-2 ms-auto','input_class' => ''])
                    <div class="col-sm-3 col-5">
                        <select name="user_id" class="select2-template" data-template="users"
                                data-ajax_url="{{ safe_route('core.user.getForSelect') }}" data-placeholder="پیگیری کننده"></select>
                    </div>
                    <div class="col-sm-3 col-5">
                        <select class="sm w-100" name="product" id="product_search"></select>
                    </div>
                </div>
            </div>
            <div class="content padding-x">
                <div id="timelines">
                    @relativeInclude('partials._timeline')
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
@endsection

@section('footer')
    <script type="module">
        $(document).ready(function () {
            $('#product_search').select2({
                selectionCssClass: "sm w-100",
                containerCssClass: "sm w-100",
                placeholder: 'انتخاب دوره',
                ajax: {
                    url: '<?php echo safe_route('lms.product.search'); ?>',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            product_search_keyword: params.term,
                            without_chapters: true,
                            per_page: 20,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.map(item => {
                            if (item.item_type == 'product') {
                                return {
                                    id: item.id,
                                    text: 'دوره: ' + item.title,
                                };
                            }
                        });
                        return {
                            results: results,
                        };
                    },
                }
            });
        });
    </script>
@endsection
