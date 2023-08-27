<section data-jsc="tabs">
    <div class="header p-0 card-info sticky-header">
        <div class="tab item active">
            <span class="title">آخرین تیکت‌های من</span>
        </div>
        <div class="tab item">
            <span class="title">سوالات دوره‌های من</span>
        </div>
        <div class="tab item">
            <span class="title">نظرات</span>
        </div>
    </div>
    <div class="tab-content active">
        @for($i=0;$i<=3;$i++)
            <a href="http://lsp.mg/support/topic/1/screen" class="list-row">
                <div class="content">

                    <div class="scrollable">
                        <div class="info {{ $i % 2 == 0 ? 'resolved' : '' }}">
                            <span class="title">{{ to_persian(rand(0,5)) }}</span>
                            <span class="subtitle">پاسخ</span>
                        </div>
                        <div class="list-col full">
                            <span class="title md">{{ FAKER('question') }}</span>
                            <small class="subtitle">
                                <img class="avatar sm d-none d-sm-inline" title="{{ FAKER('full_name') }}"
                                     src="{{ asset('img/demo/avatar/'.FAKER('avatar')) }}">
                                {{ FAKER('full_name') }}
                            </small>
                        </div>
                    </div>
                    <span class="subtitle d-none d-lg-flex" title="{{ FAKER('full_name') }}">
                                    {{ FAKER('date') }}
                                    <img class="avatar sm left" src="{{ asset('img/demo/avatar/'.FAKER('avatar')) }}">
        </span>
                    <div class="list-col ltr md-fit">
            <span class="badge-secondary-light w-md-100 w-fit">
                <i class="si-folder-open py-2 py-md-0"></i>
                <span class="d-none d-md-inline">باز شده</span>
            </span>
                    </div>
                </div>
            </a>
        @endfor
    </div>
    <div class="tab-content">
        @for($i=0;$i<=7;$i++)
            <a href="http://lsp.mg/support/topic/1/screen" class="list-row">
                <div class="content">

                    <div class="scrollable">
                        <div class="info {{ $i % 2 == 0 ? 'resolved' : '' }}">
                            <span class="title">{{ to_persian(rand(0,5)) }}</span>
                            <span class="subtitle">پاسخ</span>
                        </div>
                        <div class="list-col full">
                            <span class="title md">{{ FAKER('question') }}</span>
                            <small class="subtitle">
                                <img class="avatar sm d-none d-sm-inline" title="{{ FAKER('full_name') }}"
                                     src="{{ asset('img/demo/avatar/'.FAKER('avatar')) }}">
                                {{ FAKER('full_name') }}
                            </small>
                        </div>
                    </div>
                    <span class="subtitle d-none d-lg-flex" title="{{ FAKER('full_name') }}">
                                    {{ FAKER('date') }}
                                    <img class="avatar sm left" src="{{ asset('img/demo/avatar/'.FAKER('avatar')) }}">
        </span>
                    <div class="list-col ltr md-fit">
            <span class="badge-secondary-light w-md-100 w-fit">
                <i class="si-folder-open py-2 py-md-0"></i>
                <span class="d-none d-md-inline">باز شده</span>
            </span>
                    </div>
                </div>
            </a>
        @endfor
    </div>
    <div class="tab-content">
        @for($i=0;$i<=7;$i++)
                <?php
                $rate = rand(1, 5);
                $icon = '';
                if ($rate == 1) {
                    $icon = '<i class="icon si-emotion-happy text-success-70"></i>';
                } else if ($rate == 2) {
                    $icon = '<i class="icon si-emotion-neutral text-danger-70"></i>';
                } else if ($rate == 3) {
                    $icon = '<i class="icon si-emotion-sad text-warning-70"></i>';
                } else if ($rate == 4) {
                    $icon = '<i class="icon si-emotion-smile text-primary-70"></i>';
                } else if ($rate == 5) {
                    $icon = '<i class="icon si-emotion-smile text-secondary-70"></i>';
                }
                ?>
            <a href="http://lsp.mg/support/topic/1/screen" class="list-row">
                <div class="content">
                    <img class="avatar lg" title="{{ FAKER('full_name') }}"
                         src="{{ asset('img/demo/avatar/'.FAKER('avatar')) }}">
                    <div class="scrollable">
                        <div class="list-col full">
                            <span class="title md">{{ FAKER('full_name') }}</span>
                            <small class="subtitle">
                                {{ FAKER('feedback') }}
                            </small>
                        </div>
                    </div>
                    {!! $icon !!}
                </div>
            </a>
        @endfor
    </div>
    <div class="tab-content">
        @for($i=0;$i<=7;$i++)
                <?php
                $rate = rand(1, 5);
                $icon = '';
                if ($rate == 1) {
                    $icon = '<i class="si-emotion-happy fs-30 text-success-70"></i>';
                } else if ($rate == 2) {
                    $icon = '<i class="si-emotion-neutral fs-30 text-danger-70"></i>';
                } else if ($rate == 3) {
                    $icon = '<i class="si-emotion-sad fs-30 text-warning-70"></i>';
                } else if ($rate == 4) {
                    $icon = '<i class="si-emotion-smile fs-30 text-primary-70"></i>';
                } else if ($rate == 5) {
                    $icon = '<i class="si-emotion-smile fs-30 text-secondary-70"></i>';
                }
                ?>
            <div class="col-lg-3">
                <div class="list-row mb-0 h-100">
                    <div
                        class="content flex-column justify-content-center align-items-center text-center h-100"
                        style="gap: calc(var(--base-gutter) / 2)">
                        <img class="avatar lg" src="{{ asset('img/demo/avatar/'.FAKER('avatar')) }}"
                             alt="{{ FAKER('full_name') }}">
                        <span class="t-title">{{ FAKER('full_name') }}</span>
                        <small class="t-subtitle">{{ FAKER('date') }}</small>
                        <div class="actions">{!! $icon !!}</div>
                    </div>
                </div>
            </div>

        @endfor
    </div>
</section>
