@extends('layouts.base')
@section('title', 'آثار')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['آثار'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row flex-column-reverse flex-md-row">
                <div class="col-md-8 d-none d-md-inline filter-content">
                    <form class="row g-1" action="{{ request()->url() }}" method="get">
                        <div class="col-sm-4">
                            <input class="sm" type="text" name="s" placeholder="جستجو کنید..."
                                   value="{{ request()->get('s') }}">
                        </div>
                        <div class="col-sm-3 col-5">
                            <select class="sm w-100" name="pi" id="product_search"></select>
                        </div>
                        <div class="col-2 d-flex justify-content-md-start justify-content-end">
                            <button class="sm si-filter-2"></button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="content padding-x">
                @foreach($opuses as $opus)
                    @relativeInclude('partials._opus-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $opuses->appends(request()->all())->links('Component::pagination') }}
                    </div>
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
