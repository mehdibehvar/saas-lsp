<a href="{{ route('okb-topic-single', rand(1,100)) }}" class="list-row">
    <div class="content">
        <!--                        <div class="status bg-danger-70"></div>-->
        <div class="scrollable">
            <div class="info">
                <span class="title"><?=PERSIAN_NUMBER(rand(1,6)) ?></span>
                <span class="subtitle">پاسخ</span>
            </div>
            <div class="list-col full">
                <span class="title md"><?= FAKER('question') ?></span>
                <small class="subtitle">
                    <img class="avatar sm d-none d-sm-inline" title="<?= FAKER('full_name') ?>" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}">
                    <?= FAKER('full_name') ?></small>
            </div>
        </div>
        <span class="subtitle d-none d-lg-flex">
                            <span class="avatar-stack">
                                                @for($f=0;$f<rand(1,6);$f++)
                                    <img class="mt-0" src="{{ app_asset_url('img/demo/avatar/'.FAKER('avatar')) }}" alt="">
                                @endfor
                                                <span>{{ PERSIAN_NUMBER(rand(1,100000)) }}</span>
                                            </span>
                        </span>
        <div class="list-col ltr md-fit">
                            <span class="badge-danger-light w-md-100 w-fit">
                                <i class="si-comment-2-question py-2 py-md-0"></i>
                                <span class="d-none d-md-inline">سوال متداول</span>
                            </span>
        </div>
    </div>
</a>
