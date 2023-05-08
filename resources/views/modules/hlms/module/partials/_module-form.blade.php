<form class="content row" enctype="multipart/form-data" method="post"
      data-after-success="refresh" data-jsc="ajax-form"
      action="{{ isset($module) ? route('hlms.module.update', $module->id) : route('hlms.module.store') }}">
    @csrf
    <input type="hidden" name="backurl" value="{{ route('hlms.course.screen', $course->id) }}">
    <input type="hidden" name="course_id" value="{{ $course->id }}">

    <div class="col-lg-2 col-12">
        <div class="input-group">
            <label style="min-width: auto;">ترتیب</label>
            <input type="number" name="order" value="{{ $module->order ?? '' }}">
        </div>
    </div>

    <div class="col-lg-5 col-12">
        <div class="input-group">
            <label>نام فارسی</label>
            <input type="text" name="name_fa" value="{{ $module->name_fa ?? '' }}">
        </div>
    </div>

    <div class="col-lg-5 col-12">
        <div class="input-group">
            <input type="text" class="ltr" name="name_en" value="{{ $module->name_en ?? '' }}">
            <label class="ltr">نام انگلیسی</label>
        </div>
    </div>

    <div class="col-12">
        <textarea name="description" rows="3" placeholder="توضیحات">{!! $module->description ?? '' !!}</textarea>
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
