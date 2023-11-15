@extends('layouts.base')
@section('title', 'آزمون ساز')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('core.persona.list') => 'پرسونا','آزمون ساز'])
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
                @if(!$quiz->is_wrapper)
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
    @include('Script::ckeditor')
    <style>
//TODO
        .ck-editor__editable {
            min-height: 155px;
        }
    </style>
    <script type="module">
        function getId(name) {
            return name.replace('payload[options][', '').replace(']', '').replace('[text]', '');
        }

        function likertUpdate(_this) {
            console.log(_this.parent().parent().parent().parent().find('.max_label'))
            let val = _this.val(),
                i = val,
                maxLabel = _this.parent().parent().parent().parent().find('.max_label').val(),
                minLabel = _this.parent().parent().parent().parent().find('.min_label').val(),
                label = '',
                ratingbarContent = _this.parent().parent().parent().parent().find('.max_range_ratingbar_content');
            ratingbarContent.html('');

            while (i > 0) {
                if (i == 1) {
                    label = minLabel;
                } else if (i == val) {
                    label = maxLabel;
                }

                ratingbarContent.append('<input type="radio" name="ratingbar" value="' + i + '" data-content="' + label + '">');
                label = '';
                --i;
            }
        }

        function updateMaxLabel(_this) {
            _this.parent().parent().parent().parent().find('.max_range_ratingbar_content input:first-of-type')
                .attr('data-content', _this.val());
        }

        function updateMinLabel(_this) {
            _this.parent().parent().parent().parent().find('.max_range_ratingbar_content input:last-of-type')
                .attr('data-content', _this.val());
        }

        $(document).ready(function () {
            $('.max_range_ratingbar').each(function (index, elm) {
                likertUpdate($(elm));
            });
            $('.max_label').each(function (index, elm) {
                updateMaxLabel($(elm));
            });
            $('.min_label').each(function (index, elm) {
                updateMinLabel($(elm));
            });
        });

        $(document).on('click', '.add-option', function (e) {
            e.preventDefault();

            let lastOption = $(this).closest('form').find('.option:last'),
                html = lastOption.clone(),
                name = lastOption.find('input').attr('name'),
                id = getId(name);

            ++id;
            html.find('input[type=text]').attr('name', 'payload[options][' + id + '][text]');
            html.find('input[type=hidden]').attr('name', 'payload[options][' + id + '][is_correct]');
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
                id = getId(name);

            options.each(function (key, option) {
                let currentName = $(option).find('input').attr('name'),
                    currentId = getId(currentName);

                if (currentId > id) {
                    --currentId;
                    $(option).find('input[type=text]').attr('name', 'payload[options][' + currentId + '][text]');
                    $(option).find('input[type=hidden]').attr('name', 'payload[options][' + currentId + '][is_correct]');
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

        $(document).on('change', '.max_range_ratingbar', function () {
            likertUpdate($(this));
        });

        $(document).on('change', '.max_label', function () {
            updateMaxLabel($(this));
        });

        $(document).on('change', '.min_label', function () {
            updateMinLabel($(this));
        });

        $(document).on('change', 'input[name=is_survey]', function () {
            $('.difficulty-level, .max-point').toggleClass('d-none');
        });
    </script>
@endsection
