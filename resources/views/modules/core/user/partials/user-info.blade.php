<section data-jsc="tabs" class="collapse-content-info d-flex flex-column gap-base">
    <nav class="card-info">
        <div class="tab item active">
            <i class="d-md-none icon si-smartphone"></i>
            <div class="text d-none d-md-flex">
                <span class="title">شماره موبایل</span>
            </div>
        </div>
        <div class="tab item">
            <i class="d-md-none icon si-key"></i>
            <div class="text d-none d-md-flex">
                <span class="title">رمز عبور</span>
            </div>
        </div>
        <div class="tab item">
            <i class="d-md-none icon si-email"></i>
            <div class="text d-none d-md-flex">
                <span class="title">ایمیل</span>
            </div>
        </div>
        <div class="tab item">
            <i class="d-md-none icon si-user"></i>
            <div class="text d-none d-md-flex">
                <span class="title">نام</span>
            </div>
        </div>
        <div class="tab item">
            <i class="d-md-none icon si-user-check"></i>
            <div class="text d-none d-md-flex">
                <span class="title">تایید کاربر</span>
            </div>
        </div>
        <div class="tab item">
            <i class="d-md-none icon si-pin-3"></i>
            <div class="text d-none d-md-flex">
                <span class="title">آدرس</span>
            </div>
        </div>
        <div class="tab item">
            <i class="d-md-none icon si-sign-out"></i>
            <div class="text d-none d-md-flex">
                <span class="title">لاگین های فعال</span>
            </div>
            <span class="xs badge-primary rounded circle">{{ $user->tokens->count() }}</span>
        </div>
        {{-- <div class="tab item">
            <i class="d-none d-sm-block icon si-chart-bar-r"></i>
            <div class="text">
                <span class="title">تحصیلات</span>
            </div>
        </div>--}}

    </nav>
    <div class="tab-content active">
        @relativeInclude('mobile-form')
    </div>
    <div class="tab-content">
        @relativeInclude('password-form')
    </div>
    <div class="tab-content">
        @relativeInclude('email-form')
    </div>
    <div class="tab-content">
        @relativeInclude('name-form')
    </div>
    <div class="tab-content">
        @relativeInclude('verification-form')
    </div>
    <div class="tab-content">
        @relativeInclude('address-form', ['address' => $user->addresses->first()])
    </div>
    <div class="tab-content">
        @relativeInclude('active-logins')
    </div>
    {{-- <div class="content padding tab-content">
        @relativeInclude('education-form')
    </div>--}}
</section>