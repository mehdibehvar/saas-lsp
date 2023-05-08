@extends('layouts.base')
@section('title', request()->routeIs('core.persona.edit') ? 'ویرایش سوال' : 'افزودن سوال')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <a href="#"
                   class="item switch-type {{ ! isset($question) || ! $question->is_descriptive ? 'active' : '' }}">
                    <i class="icon si-elements-2"></i>
                    <div class="text">
                        <span class="title">چندگزینه ای</span>
                    </div>
                </a>
                <a href="#" class="item switch-type {{ isset($question) && $question->is_descriptive ? 'active' : '' }}"
                   data-type="descriptive">
                    <i class="icon si-chart-bar"></i>
                    <div class="text">
                        <span class="title">تشریحی</span>
                    </div>
                </a>
            </div>
            <form class="content ajax-form" method="post" action="">
                @csrf
                <input type="hidden" name="category"
                       value="{{ \App\Core\Persona\Enums\UserQuestionCategory::PERSONA->value }}">
                <input type="hidden" name="is_descriptive"
                       value="{{ ! isset($question) || ! $question->is_descriptive ? 0 : 1  }}">

                <div class="row padding-x pt-lg-5 justify-content-center">
                    <div class="col-xl-7 col-lg-9">
                        <div class="row mt-2 mb-3 align-items-center">
                            <div class="col-12">
                                <textarea class="editor" name="question" id="question"
                                          placeholder="متن سوال">{!! $question->question ?? '' !!}</textarea>
                            </div>

                            @if(! isset($question) || ! $question->is_descriptive)
                                @isset($question->options)
                                    @foreach($question->options as $key => $option)
                                        <div class="col-12 option">
                                            <div class="input">
                                                <input type="text" name="options[{{ $key }}]"
                                                       value="{{ $option['text'] ?? '' }}">
                                                <label>متن گزینه {{ $key }}</label>
                                                @if(! $question->is_active)
                                                    <a class="si-trash delete-option" href="#"></a>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="col-12 option">
                                        <div class="input-group">
                                            <label>گزینه ۱</label>
                                            <input type="text" name="options[1]" value="">
                                            <a class="si-trash delete-option max-w-fit" href="#"></a>
                                        </div>
                                    </div>
                                    <div class="col-12 option">
                                        <div class="input-group">
                                            <label>گزینه ۲</label>
                                            <input type="text" name="options[2]" value="">
                                            <a class="si-trash delete-option max-w-fit" href="#"></a>
                                        </div>
                                    </div>
                                    <div class="col-12 option">
                                        <div class="input-group">
                                            <label>گزینه ۳</label>
                                            <input type="text" name="options[3]" value="">
                                            <a class="si-trash delete-option max-w-fit" href="#"></a>
                                        </div>
                                    </div>
                                    <div class="col-12 option">
                                        <div class="input-group">
                                            <label>گزینه ۴</label>
                                            <input type="text" name="options[4]" value="">
                                            <a class="si-trash delete-option max-w-fit" href="#"></a>
                                        </div>
                                    </div>
                                @endisset
                                @if(! isset($question) || ! $question->is_active)
                                    <div class="col-12 mb-4">
                                        <a href="#" class="mb-2 text-primary fs-13 add-option">افزودن گزینه</a>
                                    </div>
                                @endif
                            @endif
                            <div class="col-12">
                                <div class="row align-items-center">
                                    <div class="col-sm-4">
                                        <label>میزان اهمیت سوال</label>
                                    </div>
                                    <div class="col-sm-8 d-inline-flex align-items-center">
                                        <input type="range" min="1" max="10" name="point"
                                               value="{{ $question->point ?? '' }}"
                                               oninput="this.nextElementSibling.value = this.value">
                                        <output class="me-4 fw-700 text-primary">{{ $question->point ?? '-' }}</output>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-8">
                                <label>
                                    <input class="switch" type="checkbox"
                                           name="is_active" {{ ! isset($question) || $question->is_active ? 'checked="checked"' : '' }}>
                                    وضعیت فعال / غیرفعال باشد
                                </label>
                            </div>
                            <div class="col-sm-4">
                                <button type="submit" class="btn-primary w-100">ایجاد سوال
                                    <i class="si-arrow-left-r"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </div>
@endsection
@section('footer')
    <script>
        $(document).on('click', '.switch-type', function (e) {
            let switcher = $(this),
                descriptiveInput = $('input[name=is_descriptive]'),
                wrapper = $('form .option'),
                btnAddOption = $('.add-option').parent(),
                inputs = wrapper.find('input');

            switcher.parent().find('.active').removeClass('active')
            switcher.addClass('active');

            if (switcher.data('type') == 'descriptive') {
                descriptiveInput.val(1);
                wrapper.addClass('d-none');
                btnAddOption.addClass('d-none');
                inputs.attr('disabled', 'disabled');
            } else {
                descriptiveInput.val(0);
                wrapper.removeClass('d-none');
                btnAddOption.removeClass('d-none');
                inputs.attr('disabled', false);
            }
        });

        $(document).on('click', '.add-option', function (e) {
            e.preventDefault();

            let lastOption = $('form .option:last'),
                html = lastOption.clone(),
                name = lastOption.find('input').attr('name'),
                id = name.replace('options[', '').replace(']', '');

            ++id;
            html.find('input').attr('name', 'options[' + id + ']');
            html.find('input').val('');
            html.find('label').html('گزینه ' + id);

            lastOption.after(html)
        });

        $(document).on('click', '.delete-option', function (e) {
            e.preventDefault();

            let elm = $(this),
                options = $('form .option'),
                name = elm.parent().find('input').attr('name'),
                id = name.replace('options[', '').replace(']', '');

            options.each(function (key, option) {
                let currentName = $(option).find('input').attr('name'),
                    currentId = currentName.replace('options[', '').replace(']', '');

                if (currentId > id) {
                    --currentId;
                    $(option).find('input').attr('name', 'options[' + currentId + ']');
                    $(option).find('label').html('گزینه ' + currentId);
                }
            });

            $(this).parent().parent().remove();
        });
    </script>
@endsection
