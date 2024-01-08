<div class="footer collapse-content-info">
    <form class="card-inline row ajax-form" method="post"
          action="{{ route('core.user.update-mobile-directly') }}" data-jsc="ajax-form">
        @csrf
        @method('PUT')
        <input type="hidden" name="user_id" value="{{ $user->id }}">
        <div class="col-xxxl-2 col-md-3">
            <span class="card-title"><i class="si-info icon"></i> تغییر شماره موبایل:</span>
        </div>
        <div class="col-xl-3 col-md-4 col-8">
            <div class="input">
                <input type="text" name="mobile" class="ltr" value="{{ $user->mobile }}">
                <label>شماره موبایل</label>
            </div>
        </div>
        <div class="col-xl-1 col-md-2 col-4">
            <button class="btn-primary w-100">ذخیره</button>
        </div>
        <div class="col-12">
            <p class="card-text"> قبل از تایید شماره موبایل حتما از صحت و درستی موبایل کاربر
                مطمئن شوید و از ایشان بخواهید اطلاعات هویتی
                و پیامکی برای شما ارسال نماید.</p>
        </div>
    </form>
    <form class="card-inline row ajax-form" method="post"
          action="{{ route('core.user.update-password-directly') }}" data-jsc="ajax-form">
        @csrf
        @method('PUT')
        <input type="hidden" name="user_id" value="{{ $user->id }}">
        <div class="col-xl-2 col-md-3">
            <span class="card-title"><i class="si-info icon"></i>تغیر رمز عبور :</span>
        </div>
        <div class="col-xl-3 col-md-4 col-sm-7 col-7">
            <div class="input">
                <input type="text" name="password" class="ltr"
                       value="{{ \Illuminate\Support\Str::random(12) }}">
                <label>رمز عبور</label>
            </div>
        </div>
        <div class="col-xl-2 col-md-3 col-sm-3 col-5">
            <label class="me-3 me-sm-0">
                <input type="checkbox" name="check">
                مطمئنم
            </label>
        </div>
        <div class="col-xl-1 col-md-2 col-sm-2">
            <button class="btn-primary w-100">ذخیره</button>
        </div>
        <div class="col-12">
            <p class="card-text">قبل از تغیر ایمیل یا پسورد کاربر حتما باید اطلاعات هویتی شامل
                کارت ملی و تصویر و ایمیل او را تایید
                نمایید. برای اینکار با ایمیل شخصی یا شرکت یک کد خاص و رندم (مثلا 8C1yXRUNZT) به
                آدرس iamamirsajklehi@gmail.com ارسال
                نمایید تا کاربر آن را به شما بدهد و از صحت دسترسی کاربر به ایمیلش مطمئن شوید. پس
                از این کار می توانید ایمیل یا رمز او را
                از فرم های زیر تغیر دهید:</p>
        </div>
    </form>
    <form class="card-inline row ajax-form" method="post"
          action="{{ route('core.user.update-email-directly') }}" data-jsc="ajax-form">
        @csrf
        @method('PUT')
        <input type="hidden" name="user_id" value="{{ $user->id }}">
        <div class="col-xl-2 col-md-3">
            <span class="card-title"><i class="si-info icon"></i>تغییر ایمیل :</span>
        </div>
        <div class="col-xl-3 col-md-4 col-sm-7 col-7">
            <div class="input">
                <input type="text" name="email" class="ltr" value="{{ $user->email }}">
                <label>ایمیل</label>
            </div>
        </div>
        <div class="col-xl-2 col-md-3 col-sm-3 col-5">
            <label>
                <input type="checkbox" name="check">
                مطمئنم
            </label>
        </div>
        <div class="col-xl-1 col-md-2 col-sm-2">
            <button class="btn-primary w-100">ذخیره</button>
        </div>
    </form>
    <form class="card-inline row ajax-form" method="post"
          action="{{ route('core.user.update-name-directly') }}" data-jsc="ajax-form">
        @csrf
        @method('PUT')
        <input type="hidden" name="user_id" value="{{ $user->id }}">
        <div class="col-xl-2 col-md-3">
            <span class="card-title"><i class="si-info icon"></i>تغییر نام :</span>
        </div>
        <div class="col-xl-3 col-md-4 col-sm-7 col-7">
            <div class="input">
                <input type="text" name="real_name" value="{{ $user?->real_name }}">
                <label>نام اصلی</label>
            </div>
        </div>
        <div class="col-xl-3 col-md-4 col-sm-7 col-7">
            <div class="input">
                <input type="text" name="display_name" value="{{ $user?->display_name }}">
                <label>نام نمایشی</label>
            </div>
        </div>
        <div class="col-xl-1 col-md-2 col-sm-2">
            <button class="btn-primary w-100">ذخیره</button>
        </div>
    </form>
    <form class="card-inline row ajax-form" method="post"
          action="{{ route('core.user.update-verification-info') }}" data-jsc="ajax-form">
        @csrf
        @method('PUT')
        <input type="hidden" name="user_id" value="{{ $user->id }}">
        <div class="col-xl-2 col-md-3">
            <span class="card-title"><i class="si-info icon"></i>تایید کاربر :</span>
        </div>
        <div class="col-xl-2 col-md-3 col-sm-3 col-5">
            <label>
                @if(!$user->emailVerified())
                    <input type="checkbox" name="email_verified" value="true">
                    تایید ایمیل
                @else
                    ایمیل تایید شده
                @endif
            </label>
        </div>
        <div class="col-xl-2 col-md-3 col-sm-3 col-5 me-2">
            <label>
                @if(!$user->mobileVerified())
                    <input type="checkbox" name="mobile_verified" value="true">
                    تایید شماره همراه
                @else
                    شماره تایید شده
                @endif
            </label>
        </div>
        @if(!$user->emailVerified() || !$user->mobileVerified())
            <div class="col-xl-1 col-md-2 col-sm-2">
                <button class="btn-primary w-100">ذخیره</button>
            </div>
        @endif
    </form>
</div>
