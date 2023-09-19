@extends('layouts.base')
@section('title', 'لینک ها')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['لینک ها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content p-stable">
        <section>
            <div class="header row">
                @include('Component::search-box', ['parent_class' => 'col-lg-3 col-sm-1 col-2 position-relative search-js','input_class' => ''])
                <div class="col-lg-9 col-sm-11 col-10 me-auto">
                    <a data-jsc="modal#createCustomLink" class="btn-success sm px-4 float-start">
                        <i class="si-plus-r"></i>
                        <span>افزودن لینک سفارشی</span>
                    </a>
                    <a data-jsc="modal#createLink"
                       class="btn-success sm px-4 float-start ms-2">
                        <i class="si-plus-r"></i>
                        <span>افزودن لینک داخلی</span>
                    </a>
                </div>
            </div>
            <div class="content">
                <div class="padding-x mt-4 dd" id="nestable">
                    <ol class="dd-list">
                        @foreach($quickbarLinks as $quickbarLink)
                            @relativeInclude('partials._quickbar-link-item')
                        @endforeach
                    </ol>
                </div>
                <form action="" method="POST" class="d-none">
                    @csrf
                    <input type="hidden" id="nestable-output" name="output" value="">
                </form>

                {{--Test block--}}
                {{--<div class="padding-x mt-4 dd" id="nestable2">
                    <ol class="dd-list">
                        @foreach($quickbarLinks as $quickbarLink)
                            <li class="dd-item" data-id="{{ $quickbarLink->id }}">
                                <div class="dd-handle w-100">{{ $quickbarLink->title }}</div>
                            </li>
                        @endforeach
                    </ol>
                </div>--}}

            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
    <div class="modal stable lg" id="createLink">
        <div class="card">
            <div class="header">
                <i class="icon si-plus-square"></i>
                <span>افزودن لینک</span>
                <i class="close si-cross-r"></i>
            </div>
            <div class="content">
                @relativeInclude('partials._quickbar-link-form', ['quickbarLink' => null])
            </div>
        </div>
    </div>
    <div class="modal stable lg" id="createCustomLink">
        <div class="card">
            <div class="header">
                <i class="icon si-plus-square"></i>
                <span>افزودن لینک سفارشی</span>
                <i class="close si-cross-r"></i>
            </div>
            <div class="content">
                @relativeInclude('partials._quickbar-custom-link-form', ['quickbarLink' => null])
            </div>
        </div>
    </div>
@endsection

@section('footer')
    <style>
        .dd {
            position: relative;
            display: block;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .dd-list {
            display: block;
            position: relative;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .dd-collapsed .dd-list {
            display: none;
        }

        .dd-item,
        .dd-empty,
        .dd-placeholder {
            display: block;
            position: relative;
            margin: 0;
            padding: 0;
            cursor: move;
        }

        .dd-placeholder,
        .dd-empty {
            margin: 5px 0;
            padding: 0;
            min-height: 30px;
            box-sizing: border-box;
            -moz-box-sizing: border-box;
            border: 1px dashed #b6bcbf;
        }

        .dd-empty {
            min-height: 100px;
            background-size: 60px 60px;
            background-position: 0 0, 30px 30px;
        }

        .dd-dragel {
            position: absolute;
            pointer-events: none;
            z-index: 9999;
        }

        .dd-dragel > .dd3-item > .dd3-content {
            margin: 0;
        }

        .dd-item > button {
            position: absolute;
            top: 0;
            width: 30px;
            height: 40px;
            padding: 0;
            cursor: pointer;
            overflow: hidden;
            border: 0;
            background: 0 0;
            text-align: center;
            font-weight: 400;
            font-size: 11px;
            color: transparent;
            left: 62px;
            font-weight: bold;
        }

        .dd-item > button:before,
        .dd-item > button[data-action="collapse"]:before {
            font-family: 'icomoon' !important;
            line-height: 40px;
            display: inline-block;
        }

        .dd-item > button:before {
            content: "\e967";
        }

        .dd-item > button[data-action="collapse"]:before {
            content: "\e968";
        }
    </style>
{{--    <script src="{{ asset('js/nestable.min.js') }}"></script>--}}
    <script>
/*        var old = $('#nestable-output').val();
        let updateOutput = (e) => {
            let list = e.length ? e : $(e.target),
                output = list.data('output');
            if (!output) {
                return;
            }
            if (window.JSON) {
                let new_value = window.JSON.stringify(list.nestable('serialize'));

                // output.val(new_value);
                if (old != new_value) {
                    old = new_value;
                    output.val(new_value);
                    $('#nestable-output').trigger('change');
                }
            } else {
                output.val('JSON browser support required for this demo.');
            }
        };

        $('#nestable').nestable({maxDepth: 1}).on('change', updateOutput);
        updateOutput($('#nestable').data('output', $('#nestable-output')));

        $('#nestable2').nestable({maxDepth: 1});*/

        $(document).ready(function () {
            $(".select2_template_icon").select2({
                ajax: {
                    url: '{{ route('platform.icon.getForSelect') }}',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.data.map(item => {
                            return {
                                id: item.class,
                                class: item.class,
                                text: $("<div class='select2-custom-option'><i class='"+item.class+"'></i>"+item.class+"</div>"),
                            };
                        });

                        return {results: results};
                    }
                },
                templateSelection: function (data) {
                    let icon = data.class ?? data.text;

                    return $("<div class='select2-custom-option'><i class='"+icon+"'></i>"+icon+"</div>");
                }
            });

            $(".menu-items").select2({
                ajax: {
                    url: '{{ route('platform.quickbar.menuForSelect') }}',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.map(item => {
                            return {
                                id: item.icon+'_'+item.title+'_'+item.url,
                                icon: item.icon,
                                title: item.title,
                                text: $("<div class='select2-custom-option'><i class='"+item.icon+"'></i>"+item.title+"</div>"),
                            };
                        });

                        return {results: results};
                    },
                },
                templateSelection: function (data) {
                    if(data.title && data.icon) {
                        return $("<div class='select2-custom-option'><i class='"+data.icon+"'></i>"+data.title+"</div>");
                    }

                    data = data.text.split('_');

                    return $("<div class='select2-custom-option'><i class='"+data[0]+"'></i>"+data[1]+"</div>");
                }
            });
        });
    </script>
@endsection
