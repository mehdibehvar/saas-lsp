<form class="ajax-form pt-sm-4" method="post" action="{{ safe_route('core.user.update-verification-info') }}"
      data-jsc="ajax-form">
    <div class="row align-items-center gy-2">
        @csrf
        @method('PUT')
        <input type="hidden" name="user_id" value="{{ $user->id }}">
        <div class="col-12 col-sm-4 col-xxl-3">
            <label class="lg icon-light"><i class="icon si-user-check"></i>تایید کاربر :</label>
        </div>
        <div class="col-6 col-sm-4 col-xxl-3">
            <label>
                @if (!$user->emailVerified())
                    <input type="checkbox" name="email_verified" value="true">
                    تایید ایمیل
                @else
                    <i class="icon si-check-circle-r text-success"></i>
                    ایمیل تایید شده
                @endif
            </label>
        </div>
        <div class="col-6 col-sm-4 col-xxl-3">
            <label>
                @if (!$user->mobileVerified())
                    <input type="checkbox" name="mobile_verified" value="true">
                    تایید شماره همراه
                @else
                    <i class="icon si-check-circle-r text-success"></i>
                    شماره تایید شده
                @endif
            </label>
        </div>
        @if (!$user->emailVerified() || !$user->mobileVerified())
            <div class="col-12 h-100">
                <div class="d-flex justify-content-end">
                    <button class="btn-success px-5">ذخیره</button>
                </div>
            </div>
        @endif
    </div>
</form>
