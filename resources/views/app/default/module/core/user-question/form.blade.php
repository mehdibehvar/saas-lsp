@extends('app.default.layout.base')
@section('title', request()->routeIs('core.persona.edit') ? 'ویرایش سوال' : 'افزودن سوال')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-file-plus"></i>
                    <div class="text">
                        <span class="title">{{ isset($question) ? 'ویرایش ' . $question->name : 'افزودن سوال' }}</span>
                    </div>
                </div>
            </div>
            <form class="content ajax-form" enctype="multipart/form-data" method="post" action="">
                @csrf
                <input type="hidden" name="category" value="{{ \Core\Persona\Enums\UserQuestionCategory::PERSONA->value }}">

                <div class="row padding-x pt-lg-5 justify-content-center">
                    <div class="col-xl-7 col-lg-9">
                        <div class="row mt-2 mb-3 align-items-center">
                            <div class="col-12">
                                <div class="editor" name="question" id="question" placeholder="متن سوال">{!! $question->question ?? '' !!}</div>
                            </div>
                            <div class="col-12">
                                <a href="#" class="mb-2 text-primary fs-13 add-option">افزودن گزینه</a>
                            </div>
                            @isset($question->options)
                                @foreach($question->options as $key => $option)
                                    <div class="col-12 mt-xxl-4 option">
                                        <div class="input">
                                            <input type="text" name="options[{{ $key }}]" value="{{ $option['text'] ?? '' }}">
                                            <label>متن گزینه {{ $key }}</label>
                                            <a class="si-trash delete-option" href="#"></a>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="col-12 mt-xxl-4 option">
                                    <div class="input">
                                        <input type="text" name="options[1]" value="{{ $question->options[1]['text'] ?? '' }}">
                                        <label>متن گزینه 1</label>
                                    </div>
                                </div>
                            @endisset
                            <div class="col-12 mt-xxl-4">
                                <div class="input">
                                    <input type="text" name="point" value="{{ $question->point ?? '' }}">
                                    <label>میزان اهمیت سوال (1-10)</label>
                                </div>
                            </div>
                            <div class="col-sm-8">
                                <label>
                                    <input class="switch" type="checkbox"
                                           name="is_descriptive" {{ isset($question) && $question->is_descriptive ? 'checked="checked"' : '' }}>
                                    آیا سوال تشریحی است؟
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
    @include('AppScript::quill-editor-multiple')
    @include('AppScript::magic-suggest')
    <script>
        $(document).on('click', 'input[name=is_descriptive]', function (e) {
            let wrapper = $('form .option'),
                inputs = wrapper.find('input');

            if (e.target.checked) {
                wrapper.addClass('d-none');
                inputs.attr('disabled', 'disabled');
            } else {
                wrapper.removeClass('d-none');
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
            html.find('input').attr('value', '');
            html.find('label').html('متن گزینه ' + id);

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
                    $(option).find('label').html('متن گزینه ' + currentId);
                }
            });

            $(this).parent().parent().remove();
        })
    </script>
@endsection
