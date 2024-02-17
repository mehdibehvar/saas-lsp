<form action="{{ route('core.quiz.answer.correction', $answer) }}" method="post" enctype="multipart/form-data"
      data-jsc="ajax-form" data-after-success="refresh">
    @csrf
    <div class="justify-content-between align-items-baseline">
        <div class="mt-2">
            <div class="textarea">
                <label for="">پاسخ صحیح</label>
                <textarea style="height:100px" name="corrected_answer" class="input p-2" id="" cols="30"
                          rows="30">{{$answer->corrected_answer}}</textarea>
            </div>
            <div class="textarea">
                <label for="">نمره</label>
                <input name="point" class="input p-2" value="{{$answer->point}}">
            </div>
            <div class="mt-5">
                <button type="submit" class="btn btn-primary">
                    ثبت
                </button>
            </div>
        </div>
    </div>
</form>
