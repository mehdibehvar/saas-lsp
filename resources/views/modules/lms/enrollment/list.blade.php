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
            <div class="header row flex-column-reverse flex-md-row">
                <div class="col-md-8 d-none d-md-inline filter-content">
                    <form class="row g-1" action="{{ request()->url() }}" method="get">
                        <div class="col-sm-4">
                            <input class="sm" type="text" name="s" placeholder="جستجو کنید..."
                                   value="{{ request()->get('s') }}">
                        </div>

                        <div class="col-sm-3 col-5">
                            <input type="text" name="min_progress" class="sm" placeholder="حداقل بیشرفت" value="{{ request()->get('min_progress') }}">
                        </div>
                        <div class="col-sm-3 col-5">
                            <select class="sm w-100" name="product" id="product_search"></select>
                        </div>

                        <div class="col-2 d-flex justify-content-md-start justify-content-end">
                            <button class="sm si-filter-2"></button>
                        </div>
                    </form>
                </div>

                <div class="col-md-4 ltr me-auto d-flex">
                    <a href="{{ route('lms.enrollment.import') }}" class="btn-circle sm si-import-2"
                       data-tooltip="ایمپورت دسته جمعی دانشجویان"></a>
                    <a href="" data-jsc="modal#modal-certification" class="btn-circle sm si-verified"
                       data-tooltip="صدور گواهی پایان دوره "></a>
                    <a href="" data-jsc="modal#modal-free-enrollment" class="btn-circle sm si-plus-square"
                       data-tooltip="افزودن ثبت نامی جدید"></a>
                    <a href="" data-jsc="modal#modal-active-gift" class="btn-circle sm si-user-plus"
                       data-tooltip="فعالسازی دوره هدیه"></a>
                    <button class="btn-circle sm si-filter-2 filter-btn d-inline-flex d-md-none ms-auto"></button>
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
                selectionCssClass: "sm w-100",
                containerCssClass: "sm w-100",
                placeholder: 'انتخاب دوره',
                ajax: {
                    url: '<?= route('lms.product.search') ?>',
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

            $('#product_chapter_lists').select2({
                ajax: {
                    url: '<?= route('lms.product.search') ?>',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            product_search_keyword: params.term,
                            product_item_search_keyword: params.term,
                            product_item_type: 1,
                            per_page: 20,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.map(item => {
                            if (item.item_type == 'product') {
                                return {
                                    id: item.id + '-' + item.item_type,
                                    text: 'دوره: ' + item.title,
                                };
                            } else {
                                return {
                                    id: item.id + '-' + item.item_type,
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
                            without_chapters: true,
                            per_page: 20,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.map(item => {
                            if (item.item_type == 'product') {
                                return {
                                    id: item.id + '-' + item.item_type,
                                    text: 'دوره: ' + item.title,
                                };
                            } else {
                                return {
                                    id: item.id + '-' + item.item_type,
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
