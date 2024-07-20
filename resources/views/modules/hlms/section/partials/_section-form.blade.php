<form class="content row" enctype="multipart/form-data" method="post"
      @isset($section) data-after-success="refresh" @else data-after-success="replace" data-target="#course-content" @endisset data-jsc="ajax-form"
      action="{{ isset($section) ? safe_route('hlms.section.update', $section->id) : safe_route('hlms.section.store') }}">
    @csrf
    @php($uniqueId = create_unique_id())
    <input type="hidden" name="unique_id" value="{{ $uniqueId }}">
    <input type="hidden" name="lesson_id" value="{{ $lesson->id }}">

    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>نام فارسی</label>
            <input type="text" name="name_fa" value="{{ $section->name_fa ?? '' }}">
        </div>
    </div>

    <div class="col-lg-6 col-12">
        <div class="input-group">
            <input type="text" class="ltr" name="name_en" value="{{ $section->name_en ?? '' }}">
            <label class="ltr">نام انگلیسی</label>
        </div>
    </div>

    <div class="col-12">
        <textarea name="content" class="editor"
                  @isset($section)
                      data-et="{{ $section->getMorphClass() }}" data-ei="{{ $section->id }}"
                  @else
                      data-unique_id="{{ $uniqueId }}"
                  @endisset
        >{!! $section->content ?? '' !!}</textarea>
    </div>

    <div class="col-12 mt-3">
        <div class="row d-flex align-items-center">
            <div class="col-sm-4">
                <label>
                    <input class="switch" type="checkbox"
                           name="is_active" {{ isset($section) && $section->is_active ? 'checked' : '' }}>
                    وضعیت فعال
                </label>
            </div>
            <div class="col-8 d-flex">
                <div class="me-auto">
                    @if($section)
                        <a href="{{ safe_route('core.quiz.manager', ['entity_type' => $section->getMorphClass(), 'entity_id' => $section->id, 'is_wrapper' => 1]) }}"
                           target="_blank" class="btn-light-primary px-4 ms-2">
                            <i class="si-question-r"></i>
                            <span>مدیریت و ویرایش سوالات</span>
                        </a>
                    @endif
                    <button type="submit" class="btn-primary px-4">ذخیره
                        <i class="si-arrow-left-r"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
