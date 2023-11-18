<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="{{ Vite::asset('resources/assets/img/demo/avatar').'/'.FAKER('avatar') }}" alt="{{ FAKER('full_name') }}">
            <div class="list-col">
                <span class="title">{{ FAKER('full_name') }}</span>
                <small class="subtitle">{{ 'تاریخ ورورد: '.FAKER('date') }}</small>
            </div>
            <div class="list-col">
                <span class="title">{{ FAKER('employees_position_fa') }}</span>
                <small class="subtitle"><?=FAKER('employees_contract') ?></small>
            </div>
            <div class="separator si-dollar-circle-r"></div>
            <div class="list-col">
                <span class="title">حقوق</span>
                <small class="subtitle"><?=PERSIAN_NUMBER(rand(4,20)).' میلیون تومان' ?></small>
            </div>
        </div>
        @include('Component::progress-circle', ['percent' => rand(1,100)])
        <span class="title text-success d-none d-md-flex">فعال</span>
        <a href="tel:{{ FAKER('mobile') }}" class="row-icon btn-circle sm si-phone" title="<?='موبایل: '.FAKER('mobile') ?>"></a>
        <a href="" class="row-icon btn-circle sm si-info"></a>
        <a href="" class="row-icon btn-circle sm si-edit-3"></a>
    </div>
</div>
