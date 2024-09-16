<div class="col-12 mb-2">
    <div class="d-flex mb-4 fw-700">
        @isset($loop)
            <span class="ms-2">{{ $loop->iteration }}- </span>
        @endisset
        <div class="d-inline-flex flex-wrap">
            {!! $question->question !!}
{{--            @if($question->hasAttachment())--}}
            @if(!empty(get_media_url($question->document)))
                <span class="me-2">
{{--                            (<a href="{{ storage_url($question->attachments->first()->url) }}" download="download"--}}
{{--                                class="text-primary fs-14">دانلود فایل ضمیمه</a>)--}}
                            (<a href="{{ get_media_url($question->document) }}" download="download"
                                class="text-primary fs-14">دانلود فایل ضمیمه</a>)
                        </span>
            @endif
        </div>
    </div>
    @if($question->type->isMultiChoice() && $question->hasSeveralCorrectOptions())
        <span class="text-secondary-50 fs-14">(توجه: این سوال چند گزینه صحیح دارد)</span>
    @endif
    <div class="">
        @if(!isset($userAnswer))
            @php($userAnswer = $question->answers->where('user_id', '=', auth()->id())->first())
        @endif
        @relativeInclude('types.'.$question->type->value)
    </div>
</div>

@pushif((isset($isUserParticipated) && $isUserParticipated), 'scripts')
    @include('Script::apexcharts')
@endpushif

