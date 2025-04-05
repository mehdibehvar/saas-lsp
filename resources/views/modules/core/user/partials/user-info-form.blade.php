<form class="ajax-form" method="post" action="{{ safe_route('core.user.update-info-directly', $user->id) }}"
      data-jsc="ajax-form" data-after-success="refresh">
    <div class="row align-items-center">
        @csrf
        @method('PUT')
        <input type="hidden" name="user_id" value="{{ $user->id }}">
        <div class="col-12">
            <p class="alert light mb-sm-3">
                <i class="icon si-alert-circle-r"></i>
                قبل از تغییر یا تایید شماره موبایل حتما از صحت و درستی موبایل کاربر
                مطمئن شوید و از ایشان بخواهید اطلاعات هویتی
                و پیامکی برای شما ارسال نماید.
            </p>
        </div>

        {{--Name && Persona--}}
        <div class="row align-items-center">
            <div class="col-12 col-md-4">
                <div class="input-group">
                    <label>پرسونا</label>
                    <select name="persona_id" class="select2-standard" data-placeholder="انتخاب کنید ..."
                            data-template="default-v3" data-searchable-fields="title" data-data_path="result"
                            data-ajax_url="{{ safe_route('core.persona.api.admin.v3.persona.keyValList', ['field' => 'name']) }}">
                        @if($user->persona)
                            <option selected value="{{ $user->persona_id }}">{{ $user->persona->name }}</option>
                        @endif
                    </select>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="input-group">
                    <label>نام اقعی</label>
                    <input type="text" name="real_name" value="{{ $user?->real_name }}">
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="input-group">
                    <label>نام نمایشی</label>
                    <input type="text" name="display_name" value="{{ $user?->display_name }}">
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col-md-6">
                <div class="input-group">
                    <label>شهر</label>
                    <select name="city" class="select2-standard" data-placeholder="انتخاب کنید ..."
                            data-ajax_url="{{ safe_route('core.location.city.getForSelect') }}">
                        @if($user->cityModel)
                            <option selected value="{{ $user->city }}">{{ $user->cityModel->name }}</option>
                        @endif
                    </select>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="input-group">
                    <label>عنوان شغلی</label>
                    <select name="job_id" class="select2-standard" data-tags="true" data-template="default-v3"
                            data-searchable-fields="title" data-data_path="result"
                            data-ajax_url="{{ safe_route('core.user.api.admin.v3.job.keyValList', ['field' => 'title']) }}">
                        @if($user->job)
                            <option selected value="{{ $user->job_id }}">{{ $user->job->title }}</option>
                        @endif
                    </select>
                </div>
                <p class="fs-12 text-primary-70 px-1 mt-1">می‌توانید عنوان شغلی جدید را تایپ کرده و به لیست اضافه کنید</p>
            </div>
        </div>

        {{--Mobile--}}
        <div class="row align-items-center">
            <div class="col-12 col-md-6">
                <div class="input-group">
                    <label>شماره موبایل</label>
                    <input type="text" name="mobile" class="ltr" value="{{ $user->mobile }}">
                </div>
            </div>
            <div class="col-12 col-md-6">
                <label>
                    @if(!$user->mobile_verified)
                        <input type="checkbox" name="mobile_verified"
                               value="true" {{ ($user->meta['mobile_verified'] ?? false) === true ? 'checked' : '' }}>
                        تایید شماره همراه
                    @else
                        <i class="icon si-check-circle-r text-success"></i>
                        شماره تایید شده
                    @endif
                </label>
            </div>
        </div>

        {{--Email--}}
        <div class="row align-items-center">
            <div class="col-12 col-md-6">
                <div class="input-group">
                    <label>ایمیل</label>
                    <input type="text" name="email" class="ltr" value="{{ $user->email }}">
                </div>
            </div>
            <div class="col-12 col-md-6">
                <label>
                    @if(!$user->email_verified)
                        <input type="checkbox" name="email_verified"
                               value="true" {{ ($user->meta['email_verified'] ?? false) === true ? 'checked' : '' }}>
                        تایید ایمیل
                    @else
                        <i class="icon si-check-circle-r text-success"></i>
                        ایمیل تایید شده
                    @endif
                </label>
            </div>
        </div>

        {{--Social media--}}
        <div class="row align-items-center">
            <div class="col-12 col-md-6">
                <div class="input-group">
                    <label>اینستاگرام</label>
                    <input type="text" class="ltr" name="meta[instagram]" value="{{ $user->meta['instagram'] ?? '' }}">
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="input-group">
                    <label>تلگرام</label>
                    <input type="text" class="ltr" name="meta[telegram]" value="{{ $user->meta['telegram'] ?? '' }}">
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="input-group">
                    <label>واتساپ</label>
                    <input type="text" class="ltr" name="meta[whatsapp]" value="{{ $user->meta['whatsapp'] ?? '' }}">
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="input-group">
                    <label>لینکدین</label>
                    <input type="text" class="ltr" name="meta[linkedin]" value="{{ $user->meta['linkedin'] ?? '' }}">
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="d-flex justify-content-end">
                <button class="btn-success px-5">ذخیره</button>
            </div>
        </div>
    </div>
</form>
