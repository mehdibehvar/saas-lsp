<form action="{{ route('core.quiz.answer.correction', $answer) }}" method="post" enctype="multipart/form-data"
      data-jsc="ajax-form" data-after-success="refresh">
    @csrf
    <div class="row">
        <div class="col-12">
            <label for="">توضیحات</label>
            <textarea name="corrected_answer" class="editor" placeholder="توضیحات">
                {!! $answer->corrected_answer ?? '' !!}
            </textarea>
        </div>

        <div class="col-6">
            <div class="input-group">
                <label for="">نمره</label>
                <input type="number" name="point" value="{{ $answer->point ?? $question->max_point }}">
            </div>
        </div>
        <div class="col-6">
            <button type="submit" class="btn btn-primary">
                ثبت
            </button>
        </div>
    </div>
</form>
