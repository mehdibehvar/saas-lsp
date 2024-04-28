<form class="content row" enctype="multipart/form-data" method="post"
      data-after-success="refresh" data-jsc="ajax-form"
      action="{{ isset($course) ? safe_route('hlms.course.update', $course->id) : safe_route('hlms.course.store') }}">
    @csrf
    <input type="hidden" name="backurl" value="{{ safe_route('hlms.course.list') }}">

    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>نام فارسی</label>
            <input type="text" name="name_fa" value="{{ $course->name_fa ?? '' }}">
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <input type="text" class="ltr" name="name_en" value="{{ $course->name_en ?? '' }}">
            <label class="ltr">نام انگلیسی</label>
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <input type="text" class="ltr" name="slug" value="{{ $course->slug ?? '' }}">
            <label class="ltr" style="min-width: auto">SLUG</label>
        </div>
    </div>
    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>وضعیت</label>
            <select name="status" class="sm">
                @foreach(\App\Modules\HLMS\Enums\CourseStatus::cases() as $status)
                    <option {{ isset($course) && $status == $course->status ? 'selected' : '' }}
                            value="{{ $status->value }}">{{ $status->toPersian() }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>قیمت</label>
            <input type="number" name="price" value="{{ $course->price ?? '' }}">
        </div>
    </div>
    <div class="col-12">
        <textarea name="description" rows="3" placeholder="توضیحات">{!! $course->description ?? '' !!}</textarea>
    </div>
    <div class="col-12 mt-4">
        <div class="row d-flex align-items-center">
            <div class="col-sm-8">
                <label>
                    <input class="switch" type="checkbox" name="is_sequential" {{ !isset($course) || $course->is_sequential ? 'checked' : '' }}>
                    حتما درس ها به ترتیب مشاهده شوند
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
