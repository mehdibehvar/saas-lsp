<form action="{{ safe_route('core.quiz.answer.correction', $answer) }}" method="post" enctype="multipart/form-data"
      data-jsc="ajax-form">
    @csrf
    <div class="row">
        <div class="col-12">
            <label for="">راهنمایی شما برای این سوال</label>
            <textarea name="corrected_answer" class="editor"
                      data-et="{{ $answer->getMorphClass() }}" data-ei="{{ $answer->id }}"
                      placeholder="توضیحات">{!! $answer->corrected_answer[0] ?? null !!}</textarea>
        </div>

        <div class="col-6">
            <div class="input-group">
                <label for="">نمره</label>
                <input type="number" name="point" value="{{ $answer->point }}" max="{{ $question->max_point }}" min="0">
            </div>
        </div>
        <div class="col-6">
            <button type="submit" class="btn btn-primary">ثبت</button>
        </div>
    </div>
</form>
