<div class="replay">
    <div class="header">
        <span class="title t-title md"><?= FAKER('question') ?></span>
        <div class="actions">
            <a href="#" class="btn-circle sm si-edit-3-r"></a>
            <a href="#" class="btn-circle sm si-cross-r"></a>
        </div>
    </div>
    <div class="content"><p>سلام </p>
        <p>یه سوالی داشتم از خدمتتون این بود که من ضخامت بوردر رو افزایش دادم دیدم که به داخل افزایش ضخامت میده مشابه
            پدینگ عمل میکه</p>
        <p>چرا outline از باکس مدل محسوب نمیشه؟</p>
        <p>و اینکه اگه بخوام بوردر دقیقا به طور متقارن ضخامتش بیشتر بشه ینی دقیقا وسط بوردر بیفته رو مرز باکس</p>
        <p>پراپرتی اون رو نتونستم پیدا کنم ممنون میشم برام درموردش بگین</p></div>
    <div class="row justify-content-between align-items-center">
        <div class="col-xl-7 col-lg-6 col-sm-6 d-inline-flex align-items-center">
            @include('AppComponent::like')
            <div class="avatar-stack me-3">
                <span>{{ rand(1,100000).' Likes' }}</span>
                                                @for($f=0;$f<rand(1,6);$f++)
                    <img class="mt-0" src="{{ app_asset_url('img/demo/avatar/'.FAKER('avatar')) }}" alt="">
                @endfor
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
