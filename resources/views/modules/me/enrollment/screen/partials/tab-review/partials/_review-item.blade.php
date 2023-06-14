<div class="col-lg-3">
    <div class="list-row mb-0 h-100">
        <div class="content flex-column justify-content-center align-items-center text-center h-100" style="gap: calc(var(--base-gutter) / 2)">
            <img class="avatar lg" src="{{ asset('img/demo/avatar').'/'.FAKER('avatar') }}"
                 alt="{{ FAKER('full_name')}}">
            <span class="t-title"><?= FAKER('full_name') ?></span>
            <small class="t-subtitle"><?= FAKER('date') ?></small>
            <div class="actions">{!! $icon_rand !!}</div>
        </div>
    </div>
</div>
