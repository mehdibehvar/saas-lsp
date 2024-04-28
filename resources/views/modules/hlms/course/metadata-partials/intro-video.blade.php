<form class="content tab-content padding-x col-12 ajax-form" method="post"
      action="{{ safe_route('hlms.course.update-intro-video', $course->id) }}"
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
                            <input type="text" name="title" value="{{ $course->payload['intro_video_title'] ?? '' }}">
                            <label>عنوان</label>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="btn sm w-100 position-relative">
                            <i class="si-image-download"></i>
                            آپلود ویدیو معرفی
                            <input type="file" name="file" id="banner_file" class="d-none">
                        </label>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn-primary px-5 w-100 sm">آپلود ویدیو معرفی</button>
                    </div>

                    @if(isset($course->payload['intro_video']) && $course->payload['intro_video'])
                        <div class="col-md-1">
                            <a class="btn-success w-100 sm" target="_blank"
                               href="{{ $course->payload['intro_video'] }}">دانلود</a>
                        </div>
                        <div>
                            <video controls class="img-fluid" width="100%" height="100%"
                                   src="{{ $course->payload['intro_video'] }}" type="video/mp4"></video>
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
