<div class="col-xxl-4 col-sm-6">
    <a href="{{ route('me.enrollment.screen', $enrollment['product']['id']) }}" class="card-course" style="--theme: <?=COLOR_MAKER() ?>">
                            <span class="text">
                                <span class="title lg">{{ $enrollment['product']['title'] }}</span>
                            <small class="subtitle"><?= 'مدرس: ' . FAKER('full_name') ?></small>
                            </span>
        <i class="icon si-paypal {{ $enrollment['product']['title'] }}>"></i>
        <span class="progress bg-white">
                                    <span style="width: <?=rand(0,100)?>%"></span>
                                </span>
        <span class="side-badge"><?= PERSIAN_NUMBER(rand(0, 100)) ?>٪</span>
    </a>
</div>
