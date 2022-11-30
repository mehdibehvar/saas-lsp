<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" alt="{{ FAKER('full_name') }}">
            <div class="list-col">
                <span class="title"><?=FAKER('full_name') ?></span>
                <small class="subtitle"><?='ثبت شده در '.FAKER('date') ?></small>
            </div>
            <div class="separator si-star-r d-none d-md-flex"></div>
            <div class="list-col sm">
                <small class="subtitle">امتیاز</small>
                <span class="title"><?=rand(5,10) ?></span>
            </div>
            <div class="list-col lg">
                <small class="subtitle">دوره</small>
                <span class="title"><?=FAKER('course') ?></span>
            </div>
        </div>
        <span class="title text-success d-none d-lg-flex">عمومی - تایید شده</span>
        <a href="" class="row-icon btn-circle sm si-comment-text"></a>
    </div>
</div>
