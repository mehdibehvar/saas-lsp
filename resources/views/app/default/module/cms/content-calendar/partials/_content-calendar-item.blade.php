<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <?php
                $array = array("done","deadline","");
                ?>
            <div class="sticky-note {{ $array[rand(0,2)] }}">
                <span class="title">{{ PERSIAN_NUMBER(rand(1,30)) }}</span>
                <small class="subtitle">فروردین</small>
            </div>
            <div class="list-col flex-grow-1 full">
                <span class="title">
                    مقاله:
                    <a href="#" class="text-primary-dark">{{ FAKER('article') }}</a>
                </span>
                <small class="subtitle">
                    <img class="avatar sm" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" alt="{{ FAKER('full_name') }}">
                    {{ FAKER('full_name') }}
                </small>
            </div>
            <div class="separator si-folder-r"></div>
            <div class="list-col lg">
                <span class="title">دسته:
                    <a href="#" class="text-primary-dark">{{ FAKER('cat_fa') }}</a>
                </span>
                <small class="subtitle">
                    {{ PERSIAN_NUMBER(rand(100,2000)).' کلمه نوشته‌شده' }}
                </small>
            </div>
        </div>
        <a target="_blank" href="{{ route('lms-product-edit', rand(1,100)) }}"
           class="row-icon btn-circle sm si-edit-3"></a>
    </div>
</div>
