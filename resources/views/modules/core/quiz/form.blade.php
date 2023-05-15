@extends('layouts.base')
@section('title', 'آزمون ساز')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['آزمون ساز'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-chart-bar"></i>
                    <div class="text">
                        <span class="title">مدیریت سوالات {{ $title }}</span>
                    </div>
                </div>
            </div>
            <div class="row padding-x pt-lg-3 justify-content-center">
                @if(! $quiz->is_wrapper)
                    <div class="col-xl-11 col-12">
                        @relativeInclude('partials._quiz-form')
                    </div>
                @endif

                <div class="col-xl-11 col-12 {{ $quiz->is_wrapper ? 'mt-3' : 'mt-5' }}">
                    @relativeInclude('question.list')
                </div>
            </div>
        </section>
    </div>
@endsection

@section('footer')
    @include('Script::magic-suggest')
    @include('Script::ckeditor-mini')
    <style>
        .ck-editor__editable {
            min-height: 150px;
        }
    </style>
    <script>
        $(document).on('click', '.add-option', function (e) {
            e.preventDefault();

            let lastOption = $(this).closest('form').find('.option:last'),
                html = lastOption.clone(),
                name = lastOption.find('input').attr('name'),
                id = name.replace('payload[options][', '').replace(']', '');

            ++id;
            html.find('input').attr('name', 'payload[options][' + id + ']');
            html.find('input').val('');
            html.find('label').html('گزینه ' + id).trigger('change');

            lastOption.after(html)
            html.find('label').trigger('change');
        });

        $(document).on('click', '.is-correct', function (e) {
            e.preventDefault();

            let _this = $(this),
                value = _this.hasClass('bg-success-10') ? 0 : 1;

            _this.toggleClass('bg-success-10');
            _this.parent().find('input.is-correct').val(value);
        });

        $(document).on('click', '.delete-option', function (e) {
            e.preventDefault();

            let elm = $(this),
                options = $('form .option'),
                name = elm.parent().find('input').attr('name'),
                id = name.replace('payload[options][', '').replace(']', '');

            options.each(function (key, option) {
                let currentName = $(option).find('input').attr('name'),
                    currentId = currentName.replace('payload[options][', '').replace(']', '');

                if (currentId > id) {
                    --currentId;
                    $(option).find('input').attr('name', 'payload[options][' + currentId + ']');
                    $(option).find('label').html('گزینه ' + currentId);
                }
            });

            $(this).parent().parent().remove();
        });

        $(document).on('click', '.add-answer', function (e) {
            e.preventDefault();
            $(this).parent().addClass('d-none')
            $(this).parent().parent().find('.answer.d-none').removeClass('d-none');
        });
    </script>
@endsection
