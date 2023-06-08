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
                        <x-user-participate-quiz-form :quiz="$quiz" :showStats="true"></x-user-participate-quiz-form>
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
