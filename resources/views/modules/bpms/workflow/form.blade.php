@extends('layouts.base')
@php($title = isset($workflow) ? 'ویرایش فرایند' : 'افزودن فرایند')
@section('title', $title)
@section('content')
    <div class="dash-content">
        <section data-jsc="tabs">
            <div class="header p-0 card-info sticky-header">
                @php($tab = request('tab'))
                <div class="item {{ !$tab || $tab == 'info' ? 'active' : '' }}">
                    <i class="icon si-info-r"></i>
                    <span class="title">اطلاعات فرایند</span>
                </div>
                <div class="item {{ $tab == 'variables' ? 'active' : '' }}">
                    <i class="icon si-file-invoice-r"></i>
                    <span class="title">متغییر های فرآیند</span>
                </div>
                <div class="item {{ $tab == 'states' ? 'active' : '' }}">
                    <i class="icon si-list-ordered-2-r"></i>
                    <span class="title">مراحل فرآیند</span>
                </div>
            </div>

            @relativeInclude('partials._workflow-info')
            @relativeInclude('partials._workflow-variables')
            @relativeInclude('partials._workflow-steps')

        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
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

            $('#allowed_initiators').select2({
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
