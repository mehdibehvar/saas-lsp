<section data-jsc="tabs" class="collapse-content-info d-flex flex-column gap-base">
    <nav class="card-info">
        <div class="tab item active">
            <i class="d-md-none icon si-smartphone"></i>
            <div class="text d-none d-md-flex">
                <span class="title">اطلاعات کاربری</span>
            </div>
        </div>
        <div class="tab item">
            <i class="d-md-none icon si-key"></i>
            <div class="text d-none d-md-flex">
                <span class="title">رمز عبور</span>
            </div>
        </div>
        <div class="tab item">
            <i class="d-md-none icon si-pin-3"></i>
            <div class="text d-none d-md-flex">
                <span class="title">آدرس ها</span>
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
        @relativeInclude('user-info-form')
    </div>
    <div class="tab-content">
        @relativeInclude('password-form')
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
