@extends('layouts.base')
@section('title', 'پاسخنامه ها')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['پاسخنامه ها'])
    @endcomponent
@endsection

@section('content')
    <div class="dash-content">
        <section>
            <div class="header row d-flex align-items-center">
                <div class="col-lg-6 col-sm-8 col-8">
                    <div class="row">

                        <div class="col-4">
                            <form action="{{ route('hlms.answersheet.list') }}" class="row" data-jsc="submit-onChange">
                                <select name="course" id="course" class="select2 w-100"
                                        data-placeholder="فیلتر دوره ها">
                                    <option value=""></option>
                                    @foreach($courses as $id => $name)
                                        <option value="{{ $id }}"
                                            {{ request('course') == $id ? 'selected' : '' }}>{{ $name }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </div>

                        <div class="col-4">
                            <form action="{{ route('hlms.answersheet.list') }}" class="row" data-jsc="submit-onChange">
                                <select name="subscriber" data-placeholder="فیلتر دانش‌پذیران"></select>
                            </form>
                        </div>

                        <div class="col-4">
                            <form action="{{ route('hlms.answersheet.list') }}" class="row" data-jsc="submit-onChange">
                                <select name="question" data-placeholder="فیلتر سوالات"></select>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-sm-4 col-4 me-auto d-flex">
                    <div class="me-auto" id="question-type-filter">
                        @foreach(\App\Core\Quiz\Enums\QuestionType::cases() as $case)
                            <label class="me-2 fs-14" data-baseurl="{{ route('hlms.answersheet.list') }}">
                                <input type="checkbox" name="type"
                                       {{ in_array($case->value, $types) ? 'checked' : '' }}
                                       value="{{ $case->value }}">
                                <span>{{ $case->toPersian() }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="content">
                @foreach($answers as $answer)
                    @relativeInclude('partials._answer-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $answers->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
@endsection

@section('footer')
    <script type="module">
        $(document).on('change', '#question-type-filter input', function (e) {
            e.preventDefault();

            let _this = $(this).parent().parent(),
                inputs = _this.find('input'),
                currentUrl = window.location.href,
                baseUrl = currentUrl.split('?')[0],
                values = [];

            inputs.each(function (key, input) {
                let _input = $(input);
                if (_input.is(':checked')) {
                    values.push(_input.val())
                }
            });

            location.replace(baseUrl + '?' + $.param({type: values.join('-')}));
        });

        $(document).on('change', 'textarea.result', function () {
            let _this = $(this)

            _this.parent().find('[data-jsc=copy]').attr('data-value', _this.val())
        });

        $(document).on('keyup', 'textarea.result', function () {
            let _this = $(this)

            _this.parent().find('[data-jsc=copy]').attr('data-value', _this.val())
        });

        $(document).ready(function () {
            $('select[name=subscriber]').select2({
                ajax: {
                    url: '{{ route('hlms.subscription.getForSelect') }}',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.map(item => {
                            return {
                                id: item.id,
                                text: item.display_name + ' - ' + item.email,
                            };
                        });

                        return {results: results};
                    }
                }
            });

            $('select[name=question]').select2({
                ajax: {
                    url: '{{ route('core.quiz.question.getForSelect', ['et' => ' hlms_sections']) }}',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.map(item => {
                            let div = document.createElement("div");
                            div.innerHTML = item.question;
                            let text = div.textContent || div.innerText || item.question;

                            return {
                                id: item.id,
                                text: text,
                            };
                        });

                        return {results: results};
                    }
                }
            });
        });

        function addAnswerToData(data) {
            let _this = data.tag,
                dataTag = JSON.parse(_this.attr('data-ajax')),
                content = $('textarea[name^=answer]').val();

            dataTag.content = content;
            _this.attr('data-ajax', JSON.stringify(dataTag));
        }

        // for translate user answer after success use in /partials/_answer-form data-fn="showResult"
        function showResult(data) {
            let _this = data.tag,
                responseData = data.response;

            _this.parent().find('.result-box').removeClass('d-none')
            _this.parent().find('textarea.result').html(responseData.html)
            _this.parent().find('textarea.result').trigger('change')
        }

    </script>
@endsection
