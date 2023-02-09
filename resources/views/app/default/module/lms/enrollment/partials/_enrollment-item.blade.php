<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" alt="{{ $enrollment->user->real_name }}">
            <div class="list-col">
                <span class="title">{{ $enrollment->user->real_name }}</span>
                <small class="subtitle">{{ $enrollment->user->email }}</small>
            </div>
            <div class="list-col">
                <span class="title">موبایل</span>
                <small class="subtitle">{{ $enrollment->user->mobile }}</small>
            </div>
            <div class="separator"></div>
            <div class="list-col">
                <span class="subtitle">ثبت نام {{ $enrollment->type->toPersian() }} (نقدی:{{ $enrollment->current_paid }} تومان)</span>
                <small class="title">{{ $enrollment->product->title }}</small>
            </div>
            <div class="list-col">
                <small class="subtitle">seo:google</small>
                <small class="title"><?=FAKER('date') ?></small>
            </div>
        </div>
        @include('AppComponent::progress-circle', ['percent' => $enrollment->progressPercent()])
        <span class="title text-success d-none d-md-flex">فعال</span>
        <a href="" class="row-icon btn-circle sm si-user-arrow-right" title="<?='ورود به اکانت '.FAKER('full_name') ?>"></a>
{{--        <a href="" class="row-icon btn-circle sm si-info"></a>--}}
{{--        <a href="" class="row-icon btn-circle sm si-edit-3"></a>--}}
    </div>
</div>
