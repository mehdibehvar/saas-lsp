@extends('app.default.layout.base')
@section('title', 'پاسخ های '.$persona->name)
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-file-plus"></i>
                    <div class="text">
                        <span class="title">{{ 'پاسخ های '.$persona->name }}</span>
                    </div>
                </div>
            </div>
            <form class="content ajax-form" method="post" action="">
                @csrf
                <div class="row padding-x justify-content-center">
                    <div class="col-lg-8">
                        <div class="row mt-2 align-items-center">

                            @foreach($questions as $question)
                                <div class="col-12 mt-3">
                                    <div class="question fw-700">
                                        <span class="badge-message after-none ms-2">{{ PERSIAN_NUMBER(++$loop->index) }}</span>
                                        {{ strip_tags($question->question) }}
                                    </div>
                                    @if(! $question->is_descriptive)
                                        @foreach($question->options as $id => $option)
                                            <div class="col-12 mt-2">
                                                <label class="me-3 me-sm-0">
                                                    <input type="radio" name="answers[{{ $question->id }}]" value="{{ $id }}"
                                                        {{ isset($answers[$question->id]['options']) && in_array($id, $answers[$question->id]['options']) ? 'checked=checked' : '' }}>
                                                    {{ $option['text'] }}
                                                </label>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="mt-4 col-12">
                                        <div class="editor" name="answers[{{ $question->id }}]" placeholder="">{!! $answers[$question->id]['text'] ?? null !!}</div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach

                            <div class="col-12">
                                <button type="submit" class="btn-primary">
                                    ذخیره پاسخ ها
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
@endsection
