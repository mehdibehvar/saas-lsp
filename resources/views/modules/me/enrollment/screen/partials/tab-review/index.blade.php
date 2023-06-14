<div class="tab-content padding-bottom pt-0">
    <style>
        .emoji-rate-chart {
            display: -webkit-flex;
            display: flex;
            justify-content: end;
            flex-wrap: wrap;
            padding: calc(var(--gutter) * 3) 0 calc(var(--gutter) * 4);
            margin-top: -1px;
        }

        .emoji-rate-chart > * {
            display: -webkit-flex;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: calc(var(--gutter) / 2);
            padding: 0 calc(var(--gutter) * 3);
            border-right: solid 1px var(--secondary-5);
            margin-right: -1px;
        }

        .emoji-rate-chart > .full {
            align-items: start;
            flex-grow: 1;
        }

        .emoji-rate-chart :first-child {
            border-right: 0;
            margin-right: 0;
        }

        .emoji-rate-chart .icon {
            font-size: 50px;
            color: var(--secondary-50);
        }

        .emoji-rate-chart .count {
            font-size: 18px;
            color: var(--secondary-70);
        }
    </style>
    <div class="emoji-rate-chart">
        <div class="full">
            <span class="t-title md">امتیازهای کاربران</span>
            <small class="t-subtitle">تاکنون {{ PERSIAN_NUMBER(rand(1,10000)) }} کاربر امتیاز ثبت
                کرده‌اند</small>
        </div>
        <div>
            <i class="icon si-emotion-happy-r"></i>
            <span class="count">{{ PERSIAN_NUMBER(rand(1,100)) }}</span>
        </div>
        <div>
            <i class="icon si-emotion-smile-r"></i>
            <span class="count">{{ PERSIAN_NUMBER(rand(1,100)) }}</span>
        </div>
        <div>
            <i class="icon si-emotion-sad-r"></i>
            <span class="count">{{ PERSIAN_NUMBER(rand(1,100)) }}</span>
        </div>
        <div>
            <i class="icon si-emotion-neutral-r"></i>
            <span class="count">{{ PERSIAN_NUMBER(rand(1,100)) }}</span>
        </div>
    </div>
    @for($i=0;$i<=10;$i++)
            <?php
            $icons = array(
                '<i class="si-emotion-happy fs-30 text-success-70"></i>',
                '<i class="si-emotion-neutral fs-30 text-danger-70"></i>',
                '<i class="si-emotion-sad fs-30 text-warning-70"></i>',
                '<i class="si-emotion-smile fs-30 text-primary-70"></i>');
            $icon_rand = $icons[rand(0, 3)];
            ?>
        <div class="replay padding border-0 border-bottom border-light border-radius-0">
            <div class="header align-items-center">
                <img class="avatar lg" src="{{ asset('img/demo/avatar').'/'.FAKER('avatar') }}"
                     alt="{{ FAKER('full_name')}}">
                <span class="t-title ms-4 me-3"><?= FAKER('full_name') ?></span>
                <small class="t-subtitle"><?= FAKER('date') ?></small>
                <div class="actions my-0 ms-0">{!! $icon_rand !!}</div>
            </div>
        </div>
    @endfor
</div>
