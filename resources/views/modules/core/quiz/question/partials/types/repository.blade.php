<div class="col-lg-8">
        <textarea name="question" class="editor" placeholder="متن سوال"
                  data-et="{{ isset($question) ? $question->getMorphClass() : '' }}"
                  data-ei="{{ isset($question) ? $question->id : '' }}">{!! $question->question ?? '' !!}</textarea>
</div>
<div class="col-lg-4">
            <p class="alert light mb-2 mb-sm-4">
                <i class="icon si-alert-circle-r"></i>
             پاسخ کاربر در قالب یک url خارجی وارد میشود.
            </p>
            <label>
                <input class="switch" type="checkbox"
                       name="do_description" {{ isset($question) && $question->do_description ? 'checked' : '' }}>
                <span>امکان ثبت توضیح در مورد لینک</span>
            </label>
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
                      data-et="{{ isset($question) ? $question->getMorphClass() : '' }}"
                      data-ei="{{ isset($question) ? $question->id : '' }}">{!! $question->answer_description ?? '' !!}</textarea>
            <div class="col-lg-6 col-12 mt-3">
                <div class="input-group">
                    <label>تاخیر زمانی نمایش پاسخ صحیح به کاربر</label>
                    <select name="payload[correct_answer_display_time]">
                        <option value="false">عدم نمایش پاسخ به کاربر</option>
                        <option value="0">بلافاصله پس از ارسال پاسخ</option>
                        <option value="3600">یک ساعت پس از ارسال پاسخ</option>
                        <option value="10800">سه ساعت پس از ارسال پاسخ</option>
                        <option value="21600">شش ساعت پس از ارسال پاسخ</option>
                        <option value="43200">یک روز پس از ارسال پاسخ</option>
                        <option value="129600">سه روز پس از ارسال پاسخ</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>

