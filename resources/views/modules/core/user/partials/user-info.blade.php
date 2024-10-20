<div class="footer collapse-content-info">
    <section data-jsc="tabs" class="bordered">
        <nav class="header p-0 card-info sticky-header">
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
            <div class="tab item">
                <i class="d-none d-sm-block icon si-pin-3"></i>
                <div class="text">
                    <span class="title">آدرس</span>
                </div>
            </div>
            <div class="tab item">
                <i class="d-none d-sm-block icon si-sign-out"></i>
                <div class="text">
                    <span class="title">لاگین های فعال</span>
                </div>
                <span class="xs badge-primary bg-primary-30 rounded circle">{{ $user->tokens->count() }}</span>
            </div>
{{--            <div class="tab item">
                <i class="d-none d-sm-block icon si-chart-bar-r"></i>
                <div class="text">
                    <span class="title">تحصیلات</span>
                </div>
            </div>--}}
        </nav>
        <div class="content padding tab-content active">
            @relativeInclude('mobile-form')
        </div>
        <div class="content padding tab-content">
            @relativeInclude('password-form')
        </div>
        <div class="content padding tab-content">
            @relativeInclude('email-form')
        </div>
        <div class="content padding tab-content">
            @relativeInclude('name-form')
        </div>
        <div class="content padding tab-content">
            @relativeInclude('verification-form')
        </div>
        <div class="content padding tab-content">
            @relativeInclude('address-form', ['address' => $user->addresses->first()])
        </div>
        <div class="content padding tab-content">
            @relativeInclude('active-logins')
        </div>
{{--        <div class="content padding tab-content">
            @relativeInclude('education-form')
        </div>--}}
    </section>
</div>
