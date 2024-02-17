@extends('layouts.base')
@section('title', 'لیست کوئیزها')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['کوئیزها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-2">
                    <form action="{{ route('core.quiz.list') }}" data-jsc="submit-onChange">
                        <input type="hidden" name="entity_type" value="{{ request('entity_type') }}">
                        <select name="type" id="type" class="sm">
                            <option value="">انتخاب کنید ...</option>
                            @foreach(\App\Core\Quiz\Enums\QuizType::cases() as $case)
                                <option value="{{ $case->value }}"
                                    {{ request('type') == $case->value ? 'selected' : '' }}>{{ $case->toPersian() }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <div class="col-2">
                    <form action="{{ route('core.quiz.list') }}" data-jsc="submit-onChange">
                        <input type="hidden" name="entity_type" value="{{ request('entity_type') }}">
                        <select name="product_id" class="select2-standard"
                                data-ajax_url="{{ route('getAvailableForPurchase') }}"
                                data-placeholder="فیلتر محصولات">
                            @if(request('product_id'))
                                <option hidden name="product_id" value="{{ request('product_id') }}"></option>
                            @endif
                        </select>
                    </form>
                </div>

                <div class="col-lg-2 col-sm-6 me-auto">
                    <a href="{{ route('core.quiz.manager', ['entity_type' => request('entity_type')]) }}"
                       class="btn btn-success sm">
                        <i class="si-plus-r"></i>
                        افزودن پرسش
                    </a>                </div>
            </div>

            <div class="content">
                @foreach($quizzes as $quiz)
                    @relativeInclude('partials._quiz-item', ['quiz' => $quiz])
                @endforeach
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @include('Component::action-modal')
@endsection

