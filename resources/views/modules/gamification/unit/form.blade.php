@extends('layouts.base')
@php($title = isset($unit) ? ('ویرایش '.$unit->name_fa) : 'افزودن واحد')
@section('title', $title)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('gamification.unit.list') => 'واحدهای امتیازی', $title])
    @endcomponent
@endsection
@section('content')
    <form class="dash-content" enctype="multipart/form-data" method="post"
          data-after-success="refresh" data-jsc="ajax-form"
          action="{{ isset($unit) ? route('gamification.unit.update', $unit->id) :route('gamification.unit.store') }}">
        <section data-jsc="tabs">
            @csrf
            <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

            <div class="header p-0 card-info sticky-header">
                <a class="item active" href="#">
                    <i class="icon si-dollar-r"></i>
                    <div class="text">
                        <span class="title">اطلاعات پایه</span>
                    </div>
                </a>
                <a class="item" href="#">
                    <i class="icon si-shuffle-r"></i>
                    <div class="text">
                        <span class="title">شرایط برداشت (استفاده)</span>
                    </div>
                </a>
                <a class="item" href="#">
                    <i class="icon si-repeat-r"></i>
                    <div class="text">
                        <span class="title">شرایط انتقال به کاربر دیگر</span>
                    </div>
                </a>
                <div class="me-auto">
                    @isset($unit)
                        <a href="#" class="btn btn-outline-danger sm ms-3" data-jsc="modal#action-modal"
                           data-modal='{"action":"{{ route('gamification.unit.delete', $unit->id) }}","header":"حذف واحد","message":"آیا قصد دارید این واحد را حذف کنید؟","btn":"حذف"}'>
                            حذف واحد</a>
                    @endisset
                </div>
            </div>
            @relativeInclude('partials._basic-form')
            @relativeInclude('partials._convert-conditions-form')
            @relativeInclude('partials._transfer-conditions-form')
        </section>
    </form>
    <style>
        .card-checked input.hide::after {
            left: 20px;
        }
    </style>
@endsection
@section('modals')
    @include('Component::action-modal')
@endsection
@push('scripts')
    <script type="module">
        $(document).ready(function () {
            $('.access_for').select2({
                ajax: {
                    url: '{{ route('hr.position.getForSelect') }}',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.map(item => {
                            return {
                                id: item.name_en,
                                text: item.name_fa,
                            };
                        });
                        return {
                            results: results,
                        };
                    }
                }
            });
        });
    </script>
@endpush
