<form method="POST" action="{{ route('core.bookmark.mark') }}"
      data-jsc="ajax-form" data-after-success="refresh">
    @csrf
    <input type="hidden" name="entity_type"
           value="{{ base64_encode(\App\Modules\HLMS\Entities\Lesson::class) }}">
    <input type="hidden" name="entity_id" value="{{ $lesson->id }}">

    <div class="card mb-0">
        <div class="header">
            <i class="icon si-plus-square"></i>
            <span>افزودن این درس به لیست بوکمارک</span>
            <i class="close si-cross-r"></i>
        </div>
        <div class="content">
            <label for="note">یادداشت</label>
            <textarea rows="2" id="note" name="note"></textarea>
        </div>
        <div class="footer">
            <button class="btn-primary">ذخیره</button>
        </div>
    </div>
</form>
