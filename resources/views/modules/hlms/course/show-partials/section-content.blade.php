@php
    /*TODO: replace query with relations*/
    $quiz = \App\Core\Quiz\Entities\Quiz::query()->where('entity_type', '=', 'Section')
    ->where('entity_id', '=', $section->id)->first();
@endphp

<section class="padding">
    <div class="header padding-bottom">
        <span class="t-title lg text-secondary-50">{{ $section->name_fa }}</span>
    </div>
    <div class="content padding-x">
        <div class="editor-content">
            {!! $section->content !!}
        </div>

        @if($quiz)
            <div class="list-row-simple mx-0 mt-4 mb-5 bg-primary-7">
                <div class="row">
                    <div class="col-12">
                        <div class="t-title md text-primary">
                            <i class="si-question"></i><span> سوالات زیر را پاسخ دهید</span>
                        </div>
                    </div>
                    <div class="question-box">
                        <x-quiz-questions :quiz="$quiz"></x-quiz-questions>
                    </div>
                    <div class="col-12">
                        <div id="pie-chart"></div>
                    </div>
                    <div class="col-12">
                        <div id="bar-chart"></div>
                    </div>
                    <div class="col-12">
                        <div class="card">
                            <div class="header bg-secondary-85 text-white">
                                <div class="row w-100">
                                    <div class="col-xl-5 col-6 d-flex align-items-center">
                                        <div class="input-group border-0 sm">
                                            <input type="text" placeholder="جستجو...">
                                            <button class="si-search-r"></button>
                                        </div>
                                    </div>
                                    <div class="col-xl-7 col-6 d-flex align-items-center me-auto ltr">
                                        <label>
                                            <i class="si-star"></i>
                                            <input type="checkbox" class="switch border-0">
                                        </label>
                                        <label class="ms-xl-4 ms-3 ps-xl-2">
                                            <i class="si-comment-2"></i>
                                            <input type="checkbox" class="switch border-0">
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="content">
                                <div class="card-grid-info-container">
                                    <div class="card-grid-info">
                                        @for($i=0;$i<=30;$i++)
                                            <div data-content="{{ FAKER('comment') }}" data-star="{{ PERSIAN_NUMBER(rand(1,30)) }}" data-comment="{{ PERSIAN_NUMBER(rand(1,30)) }}">
                                                <img src="{{ asset('img/demo/avatar').'/'.rand(1,22).'.png' }}" alt="{{ FAKER('full_name') }}" class="avatar">
                                                <div class="info">
                                                <span class="subtitle">
                                                    <i class="si-star"></i>
                                                    {{ PERSIAN_NUMBER(rand(1,30)) }}
                                                </span>
                                                    <span class="subtitle">
                                                    <i class="si-comment-2"></i>
                                                    {{ PERSIAN_NUMBER(rand(1,30)) }}
                                                </span>
                                                </div>
                                                <span class="title">{{ FAKER('full_name') }}</span>
                                            </div>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{--data-tooltip for next lesson--}}
        @if(!isset($loop) || $loop->last)
            <div class="list-row-simple mx-0 d-flex align-items-center end-section p-3">
                @if(!$nextSection)
                    <span>این درس تکمیل شد</span>
                @endif
                <div class="me-auto">
                    <button type="button" class="transparent float-end" data-jsc="ajax-request"
                            data-after-success="{{ $nextSection ? 'append' : 'refresh' }}"
                            data-target="#lesson_sections" data-remove=".end-section"
                            data-ajax='{"route": "{{route('hlms.completedSection', ['course' => $course->slug, 'section' => $section->id])}}","_token":"{{ csrf_token() }}"}'>
                        <span
                            data-tooltip="{{ $nextSection->name_fa ?? '' }}">{{ $nextSection ? 'ادامه' : 'رفتن به درس بعدی' }}</span>
                        <i class="si-arrow-left-r"></i>
                    </button>
                </div>
            </div>
        @endif
    </div>
</section>
