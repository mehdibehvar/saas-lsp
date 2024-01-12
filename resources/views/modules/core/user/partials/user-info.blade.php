<div class="footer collapse-content-info bg-primary-50 pt-3 pt-lg-4">
    <section data-jsc="tabs" class="w-100">
        <div class="header p-0 card-info sticky-header">
            <div class="tab item active">
                <i class="d-none d-sm-block icon si-smartphone"></i>
                <div class="text">
                    <span class="title">شماره موبایل</span>
                </div>
            </div>
            <div class="tab item">
                <i class="d-none d-sm-block icon si-key"></i>
                <div class="text">
                    <span class="title">رمز عبور</span>
                </div>
            </div>
            <div class="tab item">
                <i class="d-none d-sm-block icon si-email"></i>
                <div class="text">
                    <span class="title">ایمیل</span>
                </div>
            </div>
            <div class="tab item">
                <i class="d-none d-sm-block icon si-user"></i>
                <div class="text">
                    <span class="title">نام</span>
                </div>
            </div>
            <div class="tab item">
                <i class="d-none d-sm-block icon si-user-check"></i>
                <div class="text">
                    <span class="title">تایید کاربر</span>
                </div>
            </div>
        </div>
        <div class="content padding tab-content active">
            <form class="card-inline edit-tab ajax-form" method="post"
                action="{{ route('core.user.update-mobile-directly') }}" data-jsc="ajax-form">
                <div class="row">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                    <div class="col-12">
                        <div class="alert bg-primary-10">
                            <i class="icon si-alert-circle-r"></i>
                            <p class="card-text"> قبل از تایید شماره موبایل حتما از صحت و درستی موبایل کاربر
                                مطمئن شوید و از ایشان بخواهید اطلاعات هویتی
                                و پیامکی برای شما ارسال نماید.
                            </p>
                        </div>
                    </div>
                    <div class="col-12 col-md-4 col-xl-3">
                        <div class="d-flex align-items-center h-100">
                            <span class="card-title"><i class="icon si-smartphone"></i> تغییر شماره موبایل:</span>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="input">
                            <input type="text" name="mobile" class="ltr" value="{{ $user->mobile }}">
                            <label>شماره موبایل</label>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex justify-content-end">
                            <button class="btn-success md">ذخیره</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="content padding tab-content">
            <form class="card-inline edit-tab  ajax-form" method="post"
                action="{{ route('core.user.update-password-directly') }}" data-jsc="ajax-form">
                <div class="row">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                    <div class="col-12">
                        <div class="alert bg-primary-10">
                            <i class="icon si-alert-circle-r"></i>
                            <p class="card-text">قبل از تغیر ایمیل یا پسورد کاربر حتما باید اطلاعات هویتی شامل
                                کارت ملی و تصویر و ایمیل او را تایید
                                نمایید. برای اینکار با ایمیل شخصی یا شرکت یک کد خاص و رندم (مثلا 8C1yXRUNZT) به
                                آدرس iamamirsajklehi@gmail.com ارسال
                                نمایید تا کاربر آن را به شما بدهد و از صحت دسترسی کاربر به ایمیلش مطمئن شوید. پس
                                از این کار می توانید ایمیل یا رمز او را
                                از فرم های زیر تغیر دهید:
                            </p>
                        </div>

                    </div>
                    <div class="col-12 col-md-4 col-xl-3 col-xxl-2">
                        <div class="d-flex align-items-center h-100">
                            <span class="card-title"><i class="icon si-key"></i>تغیر رمز عبور :</span>
                        </div>
                    </div>
                    <div class="col-9 col-sm-7 col-md-4">
                        <div class="input">
                            <input type="text" name="password" class="ltr"
                                value="{{ \Illuminate\Support\Str::random(12) }}">
                            <label>رمز عبور</label>
                        </div>
                    </div>
                    <div class="col-3 col-xl-2">
                        <label class="d-flex align-items-center h-100">
                            <input type="checkbox" name="check">
                            مطمئنم
                        </label>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex justify-content-end">
                            <button class="btn-success md">ذخیره</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="content padding tab-content">
            <form class="card-inline edit-tab  ajax-form" method="post"
                action="{{ route('core.user.update-email-directly') }}" data-jsc="ajax-form">
                <div class="row">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                    <div class="col-12 col-md-4 col-xl-3 col-xxl-2">
                        <div class="d-flex align-items-center h-100">
                            <span class="card-title"><i class="icon si-email"></i>تغییر ایمیل :</span>
                        </div>
                    </div>
                    <div class="col-9 col-sm-7 col-md-4">
                        <div class="input">
                            <input type="text" name="email" class="ltr" value="{{ $user->email }}">
                            <label>ایمیل</label>
                        </div>
                    </div>
                    <div class="col-3 col-xl-2">
                        <label class="d-flex align-items-center h-100">
                            <input type="checkbox" name="check">
                            مطمئنم
                        </label>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex justify-content-end">
                            <button class="btn-success md">ذخیره</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="content padding tab-content">
            <form class="card-inline edit-tab  ajax-form" method="post"
                action="{{ route('core.user.update-name-directly') }}" data-jsc="ajax-form">
                <div class="row">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                    <div class="col-12 col-md-4  col-xxl-2">
                        <div class="d-flex align-items-center h-100">
                            <span class="card-title"><i class="icon si-user"></i>تغییر نام :</span>
                        </div>
                    </div>
                    <div class="col-12  col-md-4 col-xxl-4">
                        <div class="input">
                            <input type="text" name="real_name" value="{{ $user?->real_name }}">
                            <label>نام اصلی</label>
                        </div>
                    </div>
                    <div class="col-12  col-md-4 col-xxl-4">
                        <div class="input">
                            <input type="text" name="display_name" value="{{ $user?->display_name }}">
                            <label>نام نمایشی</label>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex justify-content-end">
                            <button class="btn-success md">ذخیره</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="content padding tab-content">
            <form class="card-inline edit-tab  ajax-form" method="post"
                action="{{ route('core.user.update-verification-info') }}" data-jsc="ajax-form">
                <div class="row">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                    <div class="col-12 col-sm-4 col-xxl-3">
                        <div class="d-flex align-items-center h-100">
                            <span class="card-title"><i class="icon si-user-check"></i>تایید کاربر :</span>
                        </div>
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
                                شماره تایید شده
                            @endif
                        </label>
                    </div>
                </div>
                @if (!$user->emailVerified() || !$user->mobileVerified())
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex justify-content-end">
                            <button class="btn-success md">ذخیره</button>
                        </div>
                    </div>
                </div>
            @endif
            </form>
        </div>
    </section>
</div>
