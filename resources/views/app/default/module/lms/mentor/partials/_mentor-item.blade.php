<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" alt="{{ FAKER('full_name') }}">
            <div class="list-col">
                <small class="subtitle">منتور</small>
                <span class="title"><?=FAKER('full_name') ?></span>
            </div>
            <div class="separator"></div>
            <div class="list-col sm">
                <small class="subtitle">موبایل</small>
                <span class="title"><?=FAKER('mobile') ?></span>
            </div>
            <div class="list-col">
                <small class="subtitle">ایمیل</small>
                <span class="title"><?=FAKER('email') ?></span>
            </div>
            <div class="list-col sm">
                <small class="subtitle">سطح</small>
                <span class="title">Medior</span>
            </div>
            <div class="list-col">
                <small class="subtitle">دوره</small>
                <span class="title"><?=FAKER('course') ?></span>
            </div>
        </div>
        <span class="title text-success d-none d-md-flex">دستیار استاد</span>
        <a href="" class="row-icon btn-circle sm si-edit-3"></a>
    </div>
</div>
