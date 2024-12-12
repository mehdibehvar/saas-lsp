@extends('layouts.base')
@section('title', 'فاکتور ها')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['فاکتور ها'])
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
                    <a href="{{ safe_route('lms.enrollment.import') }}" class="btn-circle sm si-import-2"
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
            <div class="content padding-x">
                @relativeInclude('partials._invoice-item')

                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{--{{ $enrollments->appends(request()->all())->links('Component::pagination') }}--}}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('footer')
    <script type="module">

    </script>
@endsection
