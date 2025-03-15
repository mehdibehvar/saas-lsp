@extends('layouts.base')
@section('title', 'مدارک')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['مدارک' ])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <form class="row" action="{{ request()->url() }}" method="get">
                    <div class="col-lg-2 col-md-4 col-4">
                        <input class="sm" type="text" name="s" placeholder="جستجو کنید..."
                               value="{{ request()->get('s') }}">
                    </div>
                    <div class="col-lg-2 col-md-4 col-4">
                        <select id="product_search" name="pi" data-placeholder="انتخاب دوره" class="select2-standard"
                                data-class="sm"
                                data-ajax_url="{{ safe_route('getAvailableForPurchase') }}">
                        </select>
                    </div>
                    <div class="col-lg-1 col-md-1 col-1 d-flex justify-content-md-start justify-content-end">
                        <button class="sm si-filter-2"></button>
                    </div>

                    <div class="col-lg-7 col-md-3 col-3 d-inline-flex">
                        <div class="me-auto d-inline-flex align-items-end">
                            <a href="{{ safe_route('lms.product.certification_template.list') }}"
                               data-tooltip="مدیریت قالب‌های مدارک">
                                <i class="si-image-plus icon"></i>
                            </a>
                            <a href="" data-jsc="modal#modal-bulk-student" class="btn-light sm px-3 me-3">
                                صدور مدارک دوره
                            </a>
                            <a href="" data-jsc="modal#modal-student" class="btn-success sm px-3 me-3">
                                صدور مدرک دانشجو
                            </a>
                        </div>
                    </div>
                </form>

            </div>
            <div class="content padding-x">
                @foreach($data['CertificationIndexData']->result as $certification)
                    @relativeInclude('partials._certification-item')
                @endforeach

                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $data['CertificationIndexData']->result->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @relativeInclude('partials._modal-student')
    @relativeInclude('partials._modal-bulk-student')
@endsection

@section('footer')
    <script src="{{ Vite::asset('resources/assets/js/pages/lms/lms-certification.js') }}"></script>
@endsection
