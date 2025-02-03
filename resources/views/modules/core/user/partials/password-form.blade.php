<form class="ajax-form" method="post" action="{{ safe_route('core.user.update-password-directly') }}"
      data-jsc="ajax-form">
    <div class="row align-items-center gy-2">
        @csrf
        @method('PUT')
        <input type="hidden" name="user_id" value="{{ $user->id }}">
        <div class="col-12">
            <div class="alert light mb-sm-4">
                <i class="icon si-alert-circle-r"></i>
                <p class="text">قبل از تغیر ایمیل یا پسورد کاربر حتما باید اطلاعات هویتی شامل
                    کارت ملی و تصویر و ایمیل او را تایید
                    نمایید. برای اینکار با ایمیل شخصی یا شرکت یک کد خاص و رندم (مثلا 8C1yXRUNZT) به
                    آدرس iamamirsajklehi@gmail.com ارسال
                    نمایید تا کاربر آن را به شما بدهد و از صحت دسترسی کاربر به ایمیلش مطمئن شوید. پس
                    از این کار می توانید ایمیل یا رمز او را
                    از فرم های زیر تغیر دهید:
                </p>
            </div>
        </div>
        <div class="col-12 col-md-4 col-xl-3 col-xxl-2 d-flex">
            <label class="lg icon-light"><i class="icon si-key"></i>تغیر رمز عبور :</label>
        </div>
        <div class="col-9 col-sm-7 col-md-4">
            <div class="input-group">
                <label>رمز عبور</label>
                <input type="text" name="password" class="ltr"
                       value="{{ \Illuminate\Support\Str::random(12) }}">
            </div>
        </div>
        <div class="col-3 col-xl-2">
            <label class="d-flex align-items-center h-100">
                <input type="checkbox" name="check">
                مطمئنم
            </label>
        </div>
        <div class="col-12">
            <div class="d-flex justify-content-end">
                <button class="btn-success px-5">ذخیره</button>
            </div>
        </div>
    </div>
</form>
