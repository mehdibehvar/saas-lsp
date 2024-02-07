@extends('layouts.base')
@section('title', 'لیست پاسخ‌ها')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['پاسخ‌ها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-2">
                    <form action="{{ route('core.quiz.answer.list') }}" data-jsc="submit-onChange">
                        <select name="quiz_type" id="quiz_type" class="sm">
                            <option value="">فیلتر وضعیت</option>
                            @foreach(\App\Core\Quiz\Enums\QuizType::cases() as $case)
                                <option value="{{ $case->value }}"
                                        {{ request('status') == $case->value ? 'selected' : '' }}>{{ $case->toPersian() }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>
            <div class="content">
                @foreach($answersheets as $answersheet)
                    @relativeInclude('partials._answersheet-item', ['answersheet' => $answersheet])
                @endforeach
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @include('Component::action-modal')
@endsection

