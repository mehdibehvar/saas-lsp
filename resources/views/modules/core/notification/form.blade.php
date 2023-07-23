@extends('layouts.base')
@php($title = isset($notificationMessage) ? 'ویرایش' : 'افزودن')
@section('title', $title)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('core.notificationMessage.list') => 'نوتیفیکیشن‌ها', $title])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-file-plus"></i>
                    <div class="text">
                        <span class="title">{{ isset($notificationMessage) ? ('ویرایش ' . $notificationMessage->name) : 'افزودن نوتیفیکیشن‌' }}</span>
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
    @include('Component::action-modal')
@endsection

@section('footer')
    <script>
        $(document).on('change', '.channels input[type=checkbox]', function () {
            let _this = $(this);

            if (this.checked == true) {
                $('.' + _this.val()).removeClass('d-none');
            } else {
                $('.' + _this.val()).addClass('d-none');
            }
        });

        const copy = (text) => {
            if (navigator.clipboard) {
                return navigator.clipboard.writeText(text);
            } else {
                const copyableText = document.createElement("textarea");
                copyableText.textContent = text;
                copyableText.style.position = "absolute";
                copyableText.style.left = "-9999px";
                document.body.appendChild(copyableText);
                copyableText.select();
                document.execCommand("copy");
                document.body.removeChild(copyableText);
            }
        };
    </script>
@endsection
