@extends('layouts.base')

@section('title', 'پیگیری‌های '.$workflow->type->toPersian())

@section('breadcrumb')
    @component('Component::breadcrumbs', ['withoutDashboard' => true])
        @slot('items', [route('dashboard') => 'داشبورد', 'پیگیری‌های '.$workflow->type->toPersian()])
    @endcomponent
@endsection

@section('content')
    <div class="dash-content p-stable flex-column">
        <div class="row pt-4">
            @relativeInclude('screen-partials._screen-header')
        </div>
        <div class="board">
            @foreach($workflow->states as $state)
                @relativeInclude('screen-partials._board-item')
            @endforeach
        </div>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
    <div class="modal lg" id="create_task">
        <div class="card">
            <div class="header">
                <i class="icon si-plus-square"></i>
                <span>ایجاد تسک {{ $workflow->name_fa }}</span>
                <i class="close si-cross-r"></i>
            </div>
            <div class="content task-form-wrapper">
                @relativeInclude('screen-partials._task-form', ['task' => null])
            </div>
        </div>
    </div>

    <div class="modal xl flex-column justify-content-start" id="task-details"></div>
@endsection

@push('scripts')
    @include('Script::date-picker')
    @include('Script::dragula')
    <script>
        $(document).ready(function () {
            $(document).on('click', '[data-jsc=tabs-modal] .board-tabs-vertical .item', function (e) {
                e.preventDefault();
                let parent = $(this).closest("[data-jsc=tabs-modal]");
                parent.find('.board-tabs-vertical .item').removeClass('active');
                $(this).addClass('active');
                parent.find("> * > .tab-contents > .tab-content").removeClass('active');
                parent.find("> * > .tab-contents > .tab-content:eq(" + (($(this).index())-1) + ")").addClass('active');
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

            $(document).on('change', '.related_to', function () {
                let _this = $(this),
                    value = _this.val(),
                    values = value.split(',');

                _this.parent().find('input[name=entity_type]').val(values[0]);
                _this.parent().find('input[name=entity_id]').val(values[1]);
            });

            $(document).on('click', '.task-item', function () {
                let target = $(this).data('target');

                $(target).addClass('show').show();
            });

            dragula([
                @foreach($workflow->states as $state)
                document.getElementById("state-{{ $state->id }}"),
                @endforeach
            ]);
            // removeOnSpill: false
            //     .on("drag", function(el) {
            //         el.className.replace("ex-moved", "");
            //     })
            //     .on("drop", function(el) {
            //         el.className += "ex-moved";
            //     })
            //     .on("over", function(el, container) {
            //         container.className += "ex-over";
            //     })
            //     .on("out", function(el, container) {
            //         container.className.replace("ex-over", "");
            //     });
        });
    </script>
    @include('Script::simplebar')
@endpush
