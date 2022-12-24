<div class="replay timeline">
    <div class="header">
        <div class="actions">
            <a href="#" class="btn-circle sm si-edit-3-r"></a>
            <a href="#" class="btn-circle sm si-cross-r"></a>
        </div>
    </div>
    <div class="content"><p>درود</p><p>سوال بسیار سختی پرسیدید :))) و بنده تابحال روی این مورد که border در هر دوطرف اعمال بشه دقتی نداشتم، چند مورد رو تست میکنم و اگر جواب داد باهاتون درمیون میذارم.</p><p>اما به طور کلی خاصیت border به این صورت هست که به درون اضافه میشه و برای اینکه از خارج اعمال بشه باید از <a href="https://www.w3schools.com/css/css_outline.asp" target="_blank" style="color: rgb(0, 123, 236);">outline</a> استفاده کنید.</p></div>
    <div class="row justify-content-between align-items-end">
        <div class="col-xl-7 col-lg-6 col-sm-6 d-inline-flex align-items-center">
            @include('AppComponent::like')
            <div class="avatar-stack me-3">
                @for($f=0;$f<rand(1,6);$f++)
                    <img class="mt-0" src="{{ app_asset_url('img/demo/avatar/'.FAKER('avatar')) }}" alt="">
                @endfor
                <span>{{ PERSIAN_NUMBER(rand(1,100)) }}</span>
            </div>
        </div>
        <div class="col-xl-4 col-lg-6 col-sm-5 col-7 me-auto">
            <div class="badge-info">
                <div class="avatar">
                    <img class="avatar" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}">
                    <i class="si-quotes bg-danger"></i>
                </div>
                <div class="text">
                    <span class="title"><?= FAKER('full_name') ?></span>
                    <span class="subtitle">۲ روز پیش</span>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="replay timeline">
    <div class="header">
        <div class="actions">
            <a href="#" class="btn-circle sm si-edit-3-r"></a>
            <a href="#" class="btn-circle sm si-cross-r"></a>
        </div>
    </div>
    <div class="content"><p>ممنون</p><p>ایا outline هم از پراپرتی های box model هست؟</p></div>
    <div class="row justify-content-between align-items-end">
        <div class="col-xl-7 col-lg-6 col-sm-6 d-inline-flex align-items-center">
            @include('AppComponent::like')
            <div class="avatar-stack me-3">
                @for($f=0;$f<rand(1,6);$f++)
                    <img class="mt-0" src="{{ app_asset_url('img/demo/avatar/'.FAKER('avatar')) }}" alt="">
                @endfor
                <span>{{ PERSIAN_NUMBER(rand(1,100)) }}</span>
            </div>
        </div>
        <div class="col-xl-4 col-lg-6 col-sm-5 col-7 me-auto">
            <div class="badge-info">
                <div class="avatar">
                    <img class="avatar" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}">
                    <i class="si-quotes bg-danger"></i>
                </div>
                <div class="text">
                    <span class="title"><?= FAKER('full_name') ?></span>
                    <span class="subtitle">۲ روز پیش</span>
                </div>
            </div>
        </div>
    </div>
</div>
