@extends('app.default.layout.base')
@php($title = isset($notificationTemplate) ? 'ویرایش' : 'افزودن')
@section('title', $title)
@section('breadcrumb')
    @component('AppComponent::breadcrumbs')
        @slot('items', [route('core.notificationTemplate.list') => 'اطلاعیه‌ها', $title])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-file-plus"></i>
                    <div class="text">
                        <span class="title">{{ isset($notificationTemplate) ? ('ویرایش ' . $notificationTemplate->name) : 'افزودن اطلاعیه‌' }}</span>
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
            let _this = $(this),
                id = "content_"+_this.val();

            if (this.checked == true) {
                $('#'+id).parent().removeClass('d-none');
            } else {
                $('#'+id).parent().addClass('d-none');
            }
        });
    </script>
@endsection
