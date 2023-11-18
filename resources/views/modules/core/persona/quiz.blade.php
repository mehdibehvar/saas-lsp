@extends('layouts.base')
@php($title ='سوالات')
@section('title', 'پاسخ‌های پرسونای '.$persona->name.' به سوالات')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('core.persona.list') => 'پرسونا', $title])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-file-plus"></i>
                    <div class="text">
                        <span class="title">{{ 'پاسخ‌های پرسونای '.$persona->name.' به سوالات' }}</span>
                    </div>
                </div>
            </div>
            <form class="content" method="post" action="">
                @csrf
                <div class="row padding-x">
                    <div class="col-lg-8 pe-lg-5 pe-4">
                        <div class="row mt-2 align-items-center">

                            @foreach($questions as $question)
                                <div class="col-12 mt-4">
                                    <div class="question fw-700 fs-20">
                                        {{ PERSIAN_NUMBER(++$loop->index).') '.strip_tags($question->question) }}
                                    </div>
                                    @if(! $question->is_descriptive)
                                        @foreach($question->payload['options'] as $id => $option)
                                            <div class="col-12 mt-2">
                                                <label class="me-3 me-sm-0 fs-18">
                                                    <input type="radio" name="answers[{{ $question->id }}]"
                                                           value="{{ $id }}"
                                                            {{ isset($answers[$question->id]['options']) && in_array($id, $answers[$question->id]['options']) ? 'checked=checked' : '' }}>
                                                    {{ $option['text'] }}
                                                </label>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="mt-4 col-12">
                                            <textarea class="mini-editor" name="answers[{{ $question->id }}]" id="" cols="25"
                                                      data-ei="{{ $question->id }}" data-et="{{ $question->getMorphClass() }}"
                                                      rows="4">{!! $answers[$question->id]['text'] ?? null !!}</textarea>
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
    @include('Script::ckeditor-mini')
@endsection
