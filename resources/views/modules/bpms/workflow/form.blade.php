@extends('layouts.base')
@php($title = isset($workflow) ? 'ویرایش فرایند' : 'افزودن فرایند')
@section('title', $title)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('bpms.workflow.list') => 'فرایند‌ها', $title])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section data-jsc="tabs">
            <div class="header p-0 card-info sticky-header">
                @php($tab = request('tab'))
                <div class="item cursor-pointer {{ !$tab || $tab == 'info' ? 'active' : '' }}">
                    <i class="icon si-info-r"></i>
                    <span class="title">اطلاعات فرایند</span>
                </div>
                <div class="item cursor-pointer {{ $tab == 'variables' ? 'active' : '' }}">
                    <i class="icon si-file-invoice-r"></i>
                    <span class="title">متغییر های فرایند</span>
                </div>
                <div class="item cursor-pointer {{ $tab == 'states' ? 'active' : '' }}">
                    <i class="icon si-list-ordered-2-r"></i>
                    <span class="title">مراحل فرایند</span>
                </div>
                <div class="item cursor-pointer {{ $tab == 'distribution' ? 'active' : '' }}">
                    <i class="icon si-calendar-note-r"></i>
                    <span class="title">برنامه توزیع</span>
                </div>
                <div class="item cursor-pointer {{ $tab == 'failureReason' ? 'active' : '' }}">
                    <i class="icon si-list-unordered-5-r"></i>
                    <span class="title">دلایل شکست</span>
                </div>
                <div class="item cursor-pointer {{ $tab == 'banner' ? 'active' : '' }}">
                    <i class="icon si-image-3"></i>
                    <span class="title">بنر</span>
                </div>
            </div>

            @relativeInclude('partials._workflow-info')
            @relativeInclude('partials._workflow-variables')
            @relativeInclude('partials._workflow-states')
            @relativeInclude('partials._distribution-plan')
            @relativeInclude('partials._failure-reasons')
            @relativeInclude('partials._banner')

        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $('#allowed_initiators, .allowed_owners').select2({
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

            $('#workflow_manager').select2({
                ajax: {
                    url: '/api/v1/users',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.map(item => {
                            return {
                                id: item.id,
                                text: item.display_name,
                            };
                        });
                        return {
                            results: results,
                        };
                    }
                }
            });

            $('#owner_candidates').select2({
                ajax: {
                    url: '{{ route('hr.employees.getForSelect') }}',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.data.map(item => {
                            return {
                                id: item.user_id,
                                text: item.full_name,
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
