@extends('app.default.layout.base')
@php($title = isset($notificationMessage) ? 'ویرایش' : 'افزودن')
@section('title', $title)
@section('breadcrumb')
    @component('AppComponent::breadcrumbs')
        @slot('items', [route('core.notificationMessage.list') => 'اطلاعیه‌ها', $title])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-file-plus"></i>
                    <div class="text">
                        <span class="title">{{ isset($notificationMessage) ? ('ویرایش ' . $notificationMessage->name) : 'افزودن اطلاعیه‌' }}</span>
                    </div>
                </div>
            </div>

            @relativeInclude('partials._notification-form')
        </section>
    </div>
    <style>
        .card-checked input.hide::after {
            left: 20px;
        }
    </style>
@endsection

@section('modals')
    @include('AppComponent::action-modal')
@endsection

@section('footer')
    <script>
        $(document).on('change', '.channels input[type=checkbox]', function () {
            let _this = $(this);

            if (this.checked == true) {
                $('.'+_this.val()).removeClass('d-none');
            } else {
                $('.'+_this.val()).addClass('d-none');
            }
        });
    </script>
@endsection
