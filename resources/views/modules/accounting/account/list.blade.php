@extends('layouts.base')
@section('title', 'درختواره حساب‌ها')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['درختواره حساب‌ها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-10 d-flex align-items-center">
                    @include('Component::search-box', ['parent_class' => 'position-relative search-js','input_class' => ''])
                </div>
            </div>
            <div class="content">
                <div class="padding-x">
                    @if($accounts->count() > 0)
                        @foreach($accounts as $account)
                            @relativeInclude('partials._account-item', ['account' => $account])
                        @endforeach
                    @else
                        آیتمی یافت نشد!
                    @endif
                </div>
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
    @include('Component::action-modal')
    @relativeInclude('partials._modal-import-form')
@endsection

@section('footer')
    <script type="module">
        $(document).on('submit', '.search-js', function (e) {
            e.preventDefault();
        });
        $(document).on('keyup', '.search-js input[name=s]', function (e) {
            e.preventDefault();
            let _this = $(this),
                searchKey = _this.val();

            if (searchKey == '') {
                $('.content .padding-x > .nestable').show();
                $('.content .nestable').removeClass('active').removeClass('active-nestable');
                return;
            }

            let elements = $('.nestable > .list-row .scrollable div:first-child .title:contains("' + searchKey + '")')
                .parent().parent().parent().parent().parent();

            $('.content > .padding-x > .nestable').hide();
            $('.content .nestable').removeClass('active').removeClass('active-nestable');
            $.each(elements, function (index, item) {
                let _item = $(item);
                let id = _item.data('id').toString();

                if (id.length <= 2) {
                    $('.nestable[data-id=' + id + ']').show()
                }

                while (id.length > 2) {
                    id = id.substring(0, id.length - 2);
                    item = $('.nestable[data-id=' + id + ']');
                    item.addClass('active');
                    item.addClass('active-nestable');
                    if (id.length <= 2) {
                        item.show();
                    }
                    let listItem = item.find('> .nestable');
                    listItem.addClass('active');
                }
            });
        });
    </script>
@endsection
