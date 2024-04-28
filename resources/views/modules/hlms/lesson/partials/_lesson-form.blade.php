<form class="content row" enctype="multipart/form-data" method="post"
      data-after-success="replace" data-target="#course-content" data-jsc="ajax-form"
      action="{{ isset($lesson) ? safe_route('hlms.lesson.update', $lesson->id) : safe_route('hlms.lesson.store') }}">
    @csrf
    <input type="hidden" name="backurl" value="{{ safe_route('hlms.course.screen', $course->id) }}">
    <input type="hidden" name="module_id" value="{{ $module->id }}">

    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>نام فارسی</label>
            <input type="text" name="name_fa" value="{{ $lesson->name_fa ?? '' }}">
        </div>
    </div>

    <div class="col-lg-6 col-12">
        <div class="input-group">
            <input type="text" class="ltr" name="name_en" value="{{ $lesson->name_en ?? '' }}">
            <label class="ltr">نام انگلیسی</label>
        </div>
    </div>

    <div class="col-12">
        <textarea name="description" rows="3" placeholder="توضیحات">{!! $lesson->description ?? '' !!}</textarea>
    </div>

    <div class="col-12 mt-4">
        <div class="row d-flex align-items-center">
            <div class="col-sm-8">
                <label class="ms-3">
                    <input class="switch" type="checkbox"
                           name="is_active" {{ isset($lesson) && $lesson->is_active ? 'checked' : '' }}>
                    وضعیت فعال
                </label>
                <label>
                    <input class="switch" type="checkbox"
                           name="is_published" {{ isset($lesson) && $lesson->is_published ? 'checked' : '' }}>
                    منتشر شده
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
