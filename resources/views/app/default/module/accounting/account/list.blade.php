@extends('app.default.layout.base')
@section('title', 'درختواره حساب‌ها')
@section('breadcrumb')
    @component('AppComponent::breadcrumbs')
        @slot('items', ['درختواره حساب‌ها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-10 d-flex align-items-center">
                    @include('AppComponent::search-box', ['parent_class' => 'position-relative search-js','input_class' => ''])
                </div>
            </div>
            <div class="content">
                @relativeInclude('partials.nestable')
                <div class="mt-4 d-flex padding">
                    <div class="me-auto d-flex align-items-center">
                        <form action="{{ route('accounting.account.export') }}" class="ms-2" method="post">
                            @csrf
                            <button class="btn-primary sm">اکسپورت اطلاعات</button>
                        </form>
                        <button type="button" class="btn-warning sm" data-jsc="modal#import">
                            <span>ایمپورت اطلاعات</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('AppComponent::action-modal')
    @relativeInclude('partials._modal-import-form')
@endsection

@section('footer')
    <style>
        /*-----------nestable----------------*/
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

        .dd-item, .dd-item * {
            font-size: 14px !important;
        }

        .dd-item .icon-brush.active,
        .dd-item .icon-settings.active {
            color: #655cff;
        }

        .dd-item .action-icon {
            position: absolute;
            top: 0;
            line-height: 51px;
            width: auto;
            text-align: center;
            cursor: pointer;
            font-size: 18px !important;
        }

        .dd-item .action-icon.active {
            color: var(--primary);
        }

        .dd-item .plus-icon {
            left: 35px;
            font-size: 20px !important;
            font-weight: bold;
        }

        .dd-item .delete-icon {
            left: 12px;
        }

        .dd-item .edit-icon {
            left: 60px;
        }

        .dd-item .collapse-icon {
            left: 85px;
        }

        .dd-item .box {
            display: none;
            border-top: 0 !important;
            margin-bottom: 5px;
            border-radius: 0 0 4px 4px;
            border: 1px solid #d4d4d4;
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
        }

        .dd-handle {
            display: block;
            margin-top: 10px;
            text-decoration: none;
            font-weight: normal;
            -webkit-border-radius: 4px;
            border-radius: 4px;
            box-sizing: border-box;
            -moz-box-sizing: border-box;
            border: 1px solid #d4d4d4;
            padding: 4px 10px 4px 58px;
        }

        .dd-handle p:last-child {
            margin-bottom: 0;
        }

        .dd-handle:hover {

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

        .dd-placeholder,
        .dd-empty {
            margin: 5px 0;
            padding: 0;
            min-height: 30px;
            box-sizing: border-box;
            -moz-box-sizing: border-box;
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

        .dd-dragel > .dd-item .dd-handle {
            margin-top: 0;
        }

        .dd-dragel .dd-handle {
            -webkit-box-shadow: 2px 4px 6px 0 rgba(0, 0, 0, .1);
            box-shadow: 2px 4px 6px 0 rgba(0, 0, 0, .1);
        }

        .dd-dragel > .dd3-item > .dd3-content {
            margin: 0;
        }

        .dd-placeholder,
        .dd-item,
        .dd-empty {
            background-color: #fff;
        }

        .dd-handle {
            border: 1px solid #d4d4d4;
        }

        .dd-placeholder,
        .dd-empty {
            border: 1px dashed #d4d4d4;
        }

        .dd-item > button:before,
        .dd-item > button[data-action="collapse"]:before {
            color: #3b3b3b;
        }

        .dd-item .icon-settings {
            left: 0;
        }

        .dd-item .icon-brush {
            left: 28px;
        }

        .dd-list .dd-list {
            padding-right: 20px;
            padding-left: 20px;
        }

        .dd-handle {
            padding: 7px 10px 7px 58px;
            cursor: pointer;
        }

        .dd-item > button {
            left: 40px;
        }

        /*-----------End nestable----------------*/
    </style>
    <script>
        $(document).on('submit', '.search-js', function (e) {
            e.preventDefault();
        });
        $(document).on('keyup', '.search-js input[name=s]', function (e) {
            e.preventDefault();
            let _this = $(this),
                searchKey = _this.val();
            let elements = $('.dd-handle > div:first-child:contains("' + searchKey + '")').parent().parent();

            $('#nestable .dd-item').hide();
            $.each(elements, function (index, item) {
                let _item = $(item);
                _item.show();
                let id = _item.data('id').toString()

                $('.dd-item[data-id=' + id + ']').show()
                while (id.length > 2) {
                    id = id.substring(0, id.length - 2);
                    item = $('.dd-item[data-id=' + id + ']');
                    let listItem = item.find('> ol.dd-list');
                    item.find('.collapse-icon').removeClass('si-chevron-left-r').addClass('si-chevron-down-r')
                    listItem.show();
                    $('.dd-item[data-id=' + id + ']').show();
                }
            });
        });
    </script>
@endsection
