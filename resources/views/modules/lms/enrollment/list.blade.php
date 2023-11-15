@extends('layouts.base')
@section('title', 'دانشجویان')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['دانشجویان'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('Component::search-box', ['parent_class' => 'col-xl-3 col-lg-3 col-1','input_class' => ''])
                <div class="col-9 d-flex align-items-center d-md-none me-auto ltr">
                    <button class="btn-circle sm si-filter-2 filter-btn"></button>
                    <div class="separator flex-shrink-0"></div>
                    <a href="{{ route('lms.enrollment.import') }}" class="btn-circle sm si-import-2"
                       data-tooltip="ایمپورت دسته جمعی دانشجویان"></a>
                    <a href="" data-jsc="modal#modal-certification" class="btn-circle sm si-verified" data-tooltip="صدور گواهی پایان دوره "></a>
                    <a href="" data-jsc="modal#modal-free-enrollment" class="btn-circle sm si-plus-square" data-tooltip="افزودن ثبت نامی جدید"></a>
                    <a href="" data-jsc="modal#modal-active-gift" class="btn-circle sm si-user-plus" data-tooltip="فعالسازی دوره هدیه"></a>
                </div>
                <div class="col-xl-2 col-md-2 col-6 d-none d-md-flex filter-content">
                    <div class="input sm">
                        <input type="text" name="min_progress">
                        <label>حداقل پیشرفت</label>
                    </div>
                </div>
                <div class="col-xl-2 col-md-3 col-6 d-none d-md-flex filter-content">
                    <select name="product" id="product_search"></select>
                </div>
                <div class="col-xl-5 col-lg-4 ltr d-none d-md-flex">
                    <a href="{{ route('lms.enrollment.import') }}" class="btn-circle sm si-import-2"
                       data-tooltip="ایمپورت دسته جمعی دانشجویان"></a>
                    <a href="" data-jsc="modal#modal-certification" class="btn-circle sm si-verified" data-tooltip="صدور گواهی پایان دوره "></a>
                    <a href="" data-jsc="modal#modal-free-enrollment" class="btn-circle sm si-plus-square" data-tooltip="افزودن ثبت نامی جدید"></a>
                    <a href="" data-jsc="modal#modal-active-gift" class="btn-circle sm si-user-plus" data-tooltip="فعالسازی دوره هدیه"></a>
                </div>
            </div>
            <div class="content">
                @foreach($enrollments as $enrollment)
                    @relativeInclude('partials._enrollment-item')
                @endforeach

                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $enrollments->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @relativeInclude('partials._modal-active-gift')
    @relativeInclude('partials._modal-certificate')
    {{--    @relativeInclude('partials._modal-add-header-registration')--}}
    @relativeInclude('partials._modal-refund-link')
    @relativeInclude('partials._modal-add-free-registration')
@endsection
@section('footer')
    @include('Script::select2')

    <script type="module">
        $(document).ready(function () {
            $('#users_list').select2({
                ajax: {
                    url: '<?= route('api.users.list') ?>',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                            with_chapter: true,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.map(item => {
                            return {
                                id: item.id,
                                text: item.real_name + " - " + item.email,
                            };
                        });
                        return {
                            results: results,
                        };
                    }
                }
            });

            $('#product_search').select2({
                selectionCssClass: "sm",
                placeholder: 'انتخاب دوره',
                ajax: {
                    url: '<?= route('lms.product.search') ?>',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            product_search_keyword: params.term,
                            product_item_search_keyword: params.term,
                            productItemType: 1,
                            per_page: 20,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.map(item => {
                            if(item.item_type == 'product'){
                                return {
                                    id: item.id  + '-' + item.item_type,
                                    text: 'دوره: ' + item.title,
                                };
                            }else{
                                return {
                                    id: item.id  + '-' + item.item_type,
                                    text: 'سرفصل: ' + item.title,
                                };
                            }

                        });
                        return {
                            results: results,
                        };
                    },
                }
            });

            $('#product_chapter_lists').select2({
                ajax: {
                    url: '<?= route('lms.product.search') ?>',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            product_search_keyword: params.term,
                            product_item_search_keyword: params.term,
                            productItemType: 1,
                            per_page: 20,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.map(item => {
                            if(item.item_type == 'product'){
                                return {
                                    id: item.id  + '-' + item.item_type,
                                    text: 'دوره: ' + item.title,
                                };
                            }else{
                                return {
                                    id: item.id  + '-' + item.item_type,
                                    text: 'سرفصل: ' + item.title,
                                };
                            }
                        });
                        return {
                            results: results,
                        };
                    }
                }
            });

            $('#src_product_id, #target_product_id').select2({
                ajax: {
                    url: '<?= route('lms.product.search') ?>',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            product_search_keyword: params.term,
                            product_item_search_keyword: params.term,
                            productItemType: 1,
                            per_page: 20,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.map(item => {
                            if(item.item_type == 'product'){
                                return {
                                    id: item.id + '-' + item.item_type,
                                    text: 'دوره: ' + item.title,
                                };
                            }else{
                                return {
                                    id: item.id +  '-' + item.item_type,
                                    text: 'سرفصل: ' + item.title,
                                };
                            }
                        });
                        return {
                            results: results,
                        };
                    }
                }
            });
        });
    </script>
@endsection
