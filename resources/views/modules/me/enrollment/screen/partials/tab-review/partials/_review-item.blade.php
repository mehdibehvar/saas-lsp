<div class="replay padding border-0 border-bottom border-light border-radius-0">
    <div class="header align-items-center">
        <img class="avatar lg" src="{{ asset('img/demo/avatar').'/'.FAKER('avatar') }}"
             alt="{{ FAKER('full_name')}}">
        <span class="t-title ms-4 me-3"><?= FAKER('full_name') ?></span>
        <small class="t-subtitle"><?= FAKER('date') ?></small>
        <div class="actions my-0 ms-0">{!! $icon_rand !!}</div>
    </div>
</div>
