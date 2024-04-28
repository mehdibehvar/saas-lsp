<form class="content tab-content padding-x col-12 ajax-form active" method="post"
      action="{{ safe_route('hlms.course.update-calendar', $course->id) }}"
      data-jsc="ajax-form" enctype="multipart/form-data" data-after-success="refresh">

    @csrf
    @method('PUT')
    <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

    <div class="row justify-content-center">
        <div class="col-lg-12 padding-y">
            <div class="row flex-column">
                <div class="row align-items-center">

                    <div class="col-xl-6">
                        <div class="input">
                            <input type="text" name="title" value="{{ $course->payload['calendar_title'] ?? '' }}">
                            <label>عنوان</label>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="btn sm w-100 position-relative">
                            <i class="si-image-download"></i>
                            آپلود تصویر بنر
                            <input type="file" name="file" class="d-none">
                        </label>
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn-primary px-5 w-100 sm">آپلود بنر</button>
                    </div>

                    @if(isset($course->payload['calendar_url']) && $course->payload['calendar_url'])
                        <div class="col-md-1">
                            <a class="btn-success w-100 sm" target="_blank"
                               href="{{ $course->payload['calendar_url'] }}">دانلود</a>
                        </div>

                        <div id="benner-container">
                            <img class="mt-3 radius-3" height="100"
                                 src="{{ $course->payload['calendar_url'] }}" alt="">
                        </div>
                    @else
                        <div class="col-md-1">
                            <button type="button" class="btn btn-secondary w-100 sm" disabled>دانلود</button>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</form>
