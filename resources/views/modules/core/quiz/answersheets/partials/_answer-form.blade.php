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
                <select name="point" type="number">
                    @for($i = 0; $i <= $question->max_point; $i++)
                        <option value="{{ $i }}" {{ $i === $answer->point ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
            </div>
        </div>
        <div class="col-6">
            <button type="submit" class="btn btn-primary">
                ثبت
            </button>
        </div>
    </div>
</form>
