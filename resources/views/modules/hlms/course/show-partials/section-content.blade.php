@php
    /*TODO: replace query with relations*/
    $quiz = \App\Core\Quiz\Entities\Quiz::query()->where('entity_type', '=', 'Section')
    ->where('entity_id', '=', $section->id)->first();
@endphp
<section>
    <div class="header py-2 padding-left px-0 card-info border-0">
        <div class="item">
            <div class="title padding-x">
                <h3 class="t-title lg">{{ $section->name_fa }}</h3>
            </div>
        </div>
    </div>
    <div class="content padding">
        <div class="padding-x editor-content">
            {!! $section->content !!}
        </div>
        @if($quiz)
            <div class="padding">
                <div class="list-row-simple mx-0 mt-4 bg-primary-7">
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
            </div>
        @endif
    </div>
</section>
{{--data-tooltip for next lesson--}}
@if(!isset($loop) || $loop->last)
    <section class="bg-primary-15 p-2 end-section">
        <div class="row align-items-center">
            <div class="col-lg-6">
                @if(!$nextSection)
                    <span class="badge-primary-light bg-transparent px-3">
                    <i class="si-check-circle fs-20"></i>
                    این درس تکمیل شد
                </span>
                @endif
            </div>
            <div class="col-lg-6 me-auto">
                <button type="button" class="transparent float-start px-3" data-jsc="ajax-request"
                        data-after-success="{{ $nextSection ? 'closure' : 'refresh' }}" data-fn="loadSection"
                        data-ajax='{"route": "{{route('hlms.completedSection', ['course' => $course->slug, 'section' => $section->id])}}","_token":"{{ csrf_token() }}"}'>
                        <span
                            data-tooltip="{{ $nextSection->name_fa ?? '' }}">{{ $nextSection ? 'ادامه' : 'رفتن به درس بعدی' }}</span>
                    <i class="si-arrow-left-r"></i>
                </button>
            </div>
        </div>
    </section>
    @push('scripts')
        <script>
            function loadSection(data)
            {
                let _this = data.tag,
                    response = data.response;

                $('.end-section').remove();
                $('#lesson_sections').append(response.html);
                $('.section-chapters .accordion.expanded a.active > small.info .si-record-r:first')
                    .removeClass('si-record-r').addClass('si-record')
            }
        </script>
    @endpush
@endif
