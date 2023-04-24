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
                <div class="ajax-response toast-top active success">با موفقیت ذخیره شد</div>
                @relativeInclude('partials.nestable')
                <div class="mt-4 d-flex padding">
                    <div class="me-auto d-flex align-items-center">
                        <form action="{{ route('accounting.account.export') }}" class="ms-2" method="post">
                            @csrf
                            <button class="btn-primary sm">
                                <i class="si-import-r"></i>
                                اکسپورت اطلاعات
                            </button>
                        </form>
                        <button type="button" class="btn-success sm" data-jsc="modal#import">
                            <i class="si-export-r"></i>
                            ایمپورت اطلاعات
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
