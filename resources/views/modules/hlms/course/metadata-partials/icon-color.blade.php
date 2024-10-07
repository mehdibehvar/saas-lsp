<form class="content tab-content padding-x col-12 ajax-form" method="post"
      action="{{ safe_route('hlms.course.update-icon-color', $course->id) }}"
      data-jsc="ajax-form"
      enctype="multipart/form-data"
      data-after-success="refresh">
    @csrf
    @method('PUT')
    <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

    <div class="row align-items-stretch padding">

        <div class="col-md-3">
            <div class="card padding h-100 bg-secondary-3 gap-2">
                <div class="header justify-content-center mb-auto">آیکون تک‌رنگ</div>
                <div class="px-0">
                    <div class="row">
{{--                        @if(isset($course->payload['icon_single_color']) && $course->payload['icon_single_color'])--}}
                        @if(get_media_url($course->icon_single_color) !== '')
                            <div class="col-12 padding-bottom">
                                <div class="row justify-content-center">
                                    <div class="col-lg-6">
                                        <img class="w-100" src="{{ get_media_url($course->icon_single_color) }}" alt="">
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <a class="btn sm w-100" target="_blank"
                                   href="{{ get_media_url($course->icon_single_color) }}">دانلود</a>
                            </div>
                        @else
                            <div class="col-12 text-center">
                                <span class="t-subtitle">بارگذاری نشده است</span>
                            </div>
                        @endif
                        <div class="col-lg">
                            <label class="btn sm w-100 position-relative">
                                آپلود
                                <input type="file" name="icon_single_color" id="icon_single_color"
                                       class="d-none">
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card padding h-100 bg-secondary-3 gap-2">
                <div class="header justify-content-center mb-auto">آیکون چند‌‌رنگ</div>
                <div class="px-0">
                    <div class="row">
{{--                        @if(isset($course->payload['icon_multi_color']) && $course->payload['icon_multi_color'])--}}
                        @if(get_media_url($course->icon_multi_color) !== '')
                            <div class="col-12 padding-bottom">
                                <div class="row justify-content-center">
                                    <div class="col-lg-6">
                                        <img class="w-100" src="{{ get_media_url($course->icon_multi_color) }}" alt="">
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <a class="btn sm w-100" target="_blank"
                                   href="{{ get_media_url($course->icon_multi_color) }}">دانلود</a>
                            </div>
                        @else
                            <div class="col-12 text-center">
                                <span class="t-subtitle">بارگذاری نشده است</span>
                            </div>
                        @endif
                        <div class="col-lg">
                            <label class="btn sm w-100 position-relative">
                                آپلود
                                <input type="file" name="icon_multi_color" id="icon_multi_color" class="d-none">
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card padding h-100 bg-secondary-3 gap-2">
                <div class="header justify-content-center mb-auto">رنگ</div>
                <div class="px-0">
                    <div class="row">
                        <div class="col-12 text-center padding-x d-flex flex-column align-items-center">
                            <i class="si-paint-tool fs-34 mb-4" style="color: {{ $course->payload['color'] ?? '' }}"></i>
                            <span class="t-subtitle">برای تغییر روی بخش رنگی زیر کلیک کنید</span>
                            @if(isset($course->payload['color']))
                                <span>کد رنگ فعلی: </span>
                                <span class="ltr">{{ $course->payload['color'] }}</span>
                            @endif
                        </div>
                        <div class="col-12 d-flex">
                            <input type="color" style="padding: 0 !important" name="color"
                                   value="{{ $course->payload['color'] ?? '' }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="line-separator mt-0 h-fit"></div>
            <button type="submit" class="btn-primary px-5">ذخیره
            </button>
        </div>

    </div>
</form>
