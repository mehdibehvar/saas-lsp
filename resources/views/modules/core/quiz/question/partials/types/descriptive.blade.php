<div class="col-lg-8">
    <textarea name="question" class="editor" placeholder="متن سوال"
              @isset($question)
                  data-et="{{ $question->getMorphClass() }}" data-ei="{{ $question->id }}"
              @else
                  data-unique_id="{{ $uniqueId }}"
              @endisset
             >{!! htmlentities($question->question ?? '', ENT_QUOTES, 'UTF-8') !!}</textarea>
</div>
<div class="col-lg-4">
    <div class="row">
        @relativeInclude('_common_inputs')
        <div class="col-12">
            <div class="input-group">
                <label>حداقل تعداد کلمات</label>
                <input type="number" name="payload[min_words]" value="{{ $question->payload['min_words'] ?? 1 }}" min="0">
            </div>
        </div>

{{--        <div class="col-12">--}}
{{--            <div class="input-group">--}}
{{--                <label>حداکثر تعداد کلمات</label>--}}
{{--                <input type="number" name="payload[max_words]" value="{{ $question->payload['max_words'] ?? 1000 }}" min="0">--}}
{{--            </div>--}}
{{--        </div>--}}
    </div>
</div>
<div class="col-12">
    <div class="row">
        <div class="col-12 d-flex">
            <button  class="add-answer me-auto text-primary fw-600 fs-14">
                <i class="icon si-plus-r"></i>
                <span>افزودن پاسخ صحیح این سوال</span>
            </button>
        </div>

        <div class="col-12 answer d-none">
            <p class="mt-3">درصورتی که پاسخ صحیح را بصورت ویدئویی ضبط کرده‌اید آن را از آیکون آپلود ویدئو در نوار بالای ادیتور در متن قرار دهید.</p>
            <textarea name="answer_description" class="editor" placeholder="پاسخ صحیح این سوال را وارد نمایید"
                      @isset($question)
                          data-et="{{ $question->getMorphClass() }}" data-ei="{{ $question->id }}"
                      @else
                          data-unique_id="{{ $uniqueId }}"
                      @endisset
                     >{!! htmlentities($question->answer_description ?? '', ENT_QUOTES, 'UTF-8') !!}</textarea>
            <div class="col-lg-6 col-12 mt-3">
                @php
                    $correctAnswerDisplayTime = '0';
                    if($question && isset($question->payload['correct_answer_display_time'])) {
                        $correctAnswerDisplayTime = $question->payload['correct_answer_display_time'];
                    }
                @endphp
                <div class="input-group">
                    <label>تاخیر زمانی نمایش پاسخ صحیح به کاربر</label>
                    <select name="payload[correct_answer_display_time]">
                        <option value="false" {{ $correctAnswerDisplayTime === 'false' ? 'selected' : '' }}>عدم نمایش پاسخ به کاربر</option>
                        <option value="0" {{ $correctAnswerDisplayTime === '0' ? 'selected' : '' }}>بلافاصله پس از ارسال پاسخ</option>
                        <option value="3600" {{ $correctAnswerDisplayTime === '3600' ? 'selected' : '' }}>یک ساعت پس از ارسال پاسخ</option>
                        <option value="10800" {{ $correctAnswerDisplayTime === '10800' ? 'selected' : '' }}>سه ساعت پس از ارسال پاسخ</option>
                        <option value="21600" {{ $correctAnswerDisplayTime === '21600' ? 'selected' : '' }}>شش ساعت پس از ارسال پاسخ</option>
                        <option value="43200" {{ $correctAnswerDisplayTime === '43200' ? 'selected' : '' }}>یک روز پس از ارسال پاسخ</option>
                        <option value="129600" {{ $correctAnswerDisplayTime === '129600' ? 'selected' : '' }}>سه روز پس از ارسال پاسخ</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>

