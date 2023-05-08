<form class="content row" enctype="multipart/form-data" method="post"
      data-after-success="refresh" data-jsc="ajax-form"
      action="{{ isset($section) ? route('hlms.section.update', $section->id) : route('hlms.section.store') }}">
    @csrf
    <input type="hidden" name="backurl" value="{{ route('hlms.course.screen', $course->id) }}">
    <input type="hidden" name="lesson_id" value="{{ $lesson->id }}">

    <div class="col-lg-2 col-12">
        <div class="input-group">
            <label style="min-width: auto">ترتیب</label>
            <input type="number" name="order" value="{{ $section->order ?? '' }}">
        </div>
    </div>

    <div class="col-lg-5 col-12">
        <div class="input-group">
            <label>نام فارسی</label>
            <input type="text" name="name_fa" value="{{ $section->name_fa ?? '' }}">
        </div>
    </div>

    <div class="col-lg-5 col-12">
        <div class="input-group">
            <input type="text" class="ltr" name="name_en" value="{{ $section->name_en ?? '' }}">
            <label class="ltr">نام انگلیسی</label>
        </div>
    </div>

    <div class="col-12">
        <textarea name="content" class="editor">{!! $section->content ?? '' !!}</textarea>
    </div>

    <div class="col-12 mt-5">
        <div class="row d-flex align-items-center">
            <div class="col-sm-8">
                <label>
                    <input class="switch" type="checkbox"
                           name="is_active" {{ isset($lesson) && $lesson->is_active ? 'checked' : '' }}>
                    وضعیت فعال
                </label>
            </div>
            <div class="col-4 d-flex">
                <button type="submit" class="btn-primary px-5 me-auto">ذخیره
                    <i class="si-arrow-left-r"></i>
                </button>
            </div>
        </div>
    </div>
</form>
