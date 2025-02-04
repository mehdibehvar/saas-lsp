<form class="ajax-form" method="post" action="{{ safe_route('core.user.update-mobile-directly') }}"
    data-jsc="ajax-form">
    <div class="row align-items-center">
        @csrf
        @method('PUT')
        <input type="hidden" name="user_id" value="{{ $user->id }}">
        <div class="col-12">
            <p class="alert light mb-sm-4">
                <i class="icon si-alert-circle-r"></i>
                قبل از تایید شماره موبایل حتما از صحت و درستی موبایل کاربر
                مطمئن شوید و از ایشان بخواهید اطلاعات هویتی
                و پیامکی برای شما ارسال نماید.

            </p>
        </div>
        <div class="col-12 col-md-4 col-xl-3 d-flex">
            <label class="lg icon-light">
                <i class="icon si-smartphone"> </i>
                تغییر شماره موبایل:
            </label>
        </div>
        <div class="col-12 col-md-8 col-xl-5">
            <div class="input-group">
                <label>شماره موبایل</label>
                <input type="text" name="mobile" class="ltr" value="{{ $user->mobile }}">
            </div>
        </div>
        <div class="col-12">
            <div class="d-flex justify-content-end">
                <button class="btn-success px-5">ذخیره</button>
            </div>
        </div>
    </div>
</form>