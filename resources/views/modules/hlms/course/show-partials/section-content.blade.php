@php
    /*TODO: replace query with relations*/
    $quiz = \App\Core\Quiz\Entities\Quiz::query()->where('entity_type', '=', 'Section')
    ->where('entity_id', '=', $section->id)->first();
@endphp

@if(!isset($loop) && !$loop->first)
    <div class="separator"></div>
@endif

<h2 class="{{ !isset($loop) && !$loop->first ? 'mt-5' : ''  }} mb-4">{{ $section->name_fa }}</h2>

{!! $section->content !!}

@if($quiz)
    <div class="list-row-simple mx-0 mt-4 mb-5 bg-primary-7">
        <div class="row">
            <div class="col-12">
                <div class="t-title md"><i class="si-question"></i><span> سوالات زیر را پاسخ دهید</span></div>
            </div>
            <x-quiz-questions :quiz="$quiz"></x-quiz-questions>
        </div>
    </div>
@endif

{{--data-tooltip for next lesson--}}
@if(isset($Loop) && $loop->last)
    <div class="list-row-simple mx-0 mt-5 d-flex align-items-center">
        <div class="me-auto">
            <button type="button" class="transparent float-end" data-jsc="modal#next_section" data-tooltip=""
                    data-modal='{"action":"{{ route('hlms.completedSection', ['course' => $course->slug, 'section' => $section->id]) }}","header":"تکمیل جلسه","message":"آیا اطمینان دارید که جلسه مورد نظر را کامل کرده اید؟","btn":"تکمیل"}'>
                <span>ادامه</span>
                <i class="si-arrow-left-r"></i>
            </button>
        </div>
    </div>
@endif
