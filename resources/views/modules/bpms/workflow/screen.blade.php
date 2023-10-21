@extends('layouts.base')

@section('title', 'پیگیری‌های '.$workflow->type->toPersian())

@section('breadcrumb')
    @component('Component::breadcrumbs', ['withoutDashboard' => true])
        @slot('items', [route('dashboard') => 'داشبورد', 'پیگیری‌های '.$workflow->type->toPersian()])
    @endcomponent
@endsection

@section('content')
    <div class="dash-content p-stable" style="height: calc(100vh - var(--navbar-height));">
        <section class="parent h-100">
            @relativeInclude('screen-partials._screen-header')
            <div class="board">
                @relativeInclude('screen-partials._globally-search', ['type' => $workflow->type])
                @foreach($separatedTasks as $separatedTask)
                    @relativeInclude('screen-partials._board-item')
                @endforeach
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
    @include('modules.bpms.workflow.screen-partials._modal-create-task')
    @include('modules.bpms.workflow.screen-partials._modal-task-details')
{{--    @include('modules.bpms.workflow.screen-partials._modal-generate-social-link')--}}
@endsection

@push('scripts')
    @include('Script::date-picker')
    <script>
        $(document).ready(function () {
            $(document).on('click', '[data-jsc=tabs-modal] .board-tabs-vertical .item', function (e) {
                e.preventDefault();
                let parent = $(this).closest("[data-jsc=tabs-modal]");
                parent.find('.board-tabs-vertical .item').removeClass('active');
                $(this).addClass('active');
                parent.find("> * > .tab-contents > .tab-content").removeClass('active');
                parent.find("> * > .tab-contents > .tab-content:eq(" + (($(this).index()) - 1) + ")").addClass('active');
            });

            $('select.user').select2({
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

            $('select.owner').select2({
                ajax: {
                    url: '{{ route('bpms.workflow.task.available.owners', $workflow->id) }}',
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

            $('.related_to').select2({
                placeholder: 'انتخاب محصول',
                selectionCssClass: "sm",
                ajax: {
                    url: '{{ route('getAvailableForPurchase') }}',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.map(item => {
                            return {
                                id: item.table + ',' + item.id,
                                text: item.table_fa + ' > ' + item.title,
                            };
                        });
                        return {
                            results: results,
                        };
                    }
                }
            });

            updateRelatedTo($('.related_to'))
            $(document).on('change', '.related_to', function () {
                let _this = $(this);

                updateRelatedTo(_this)
            });

            function updateRelatedTo(_this) {
                let value = _this.val(),
                    values = value.split('-');
                _this.parent().find('input[name=entity_type]').val(values[0]);
                _this.parent().find('input[name=entity_id]').val(values[1]);
            }

            $(document).on('click', '.task-item', function () {
                let target = $(this).data('target');

                $(target).addClass('show').show();
            });
        });
    </script>
    @include('Script::simplebar')
    <script src="{{ asset('js/pages/bpms-workflow-screen.js') }}"></script>
@endpush
