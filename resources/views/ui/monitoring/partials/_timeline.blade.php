@php
    $data = [
        [
            'date' => '۲۵ فروردین ۱۴۰۳',
            'items' => [
                [
                    'class' => 'success',
                    'badge-class' => '',
                    'date' => '۱ ساعت پیش',
                    'title' => 'ایجاد تسک',
                    'icon' => 'si-note',
                    'description' => 'یک تسک جدید برای پیگیری دوره فلان برای کاربر فلان ایجاد کرد',
                    'bullet-bg' => 'var(--success)',
                    'line-bg' => 'var(--success-50)',
                ],
                [
                    'class' => '',
                    'date' => '۷ ساعت پیش',
                    'title' => 'ویرایش تسک',
                    'icon' => 'si-edit',
                    'description' => 'خانم فلانی یک پیگیری جدیدی برای دوره فلان انجام داد',
                    'bullet-bg' => 'var(--danger)',
                    'line-bg' => 'var(--danger-50)',
                ],
                [
                    'class' => '',
                    'date' => 'دیروز',
                    'title' => 'ثبت پیگیری',
                    'icon' => 'si-phone',
                    'description' => 'سیستم تسک فلان را به فلانی ارجاع داد',
                    'bullet-bg' => 'var(--secondary)',
                    'line-bg' => 'var(--secondary-50)',
                ],
            ],
        ],
        [
            'date' => '۵ اردیبهشت ۱۴۰۳',
            'items' => [
                [
                    'class' => '',
                    'date' => '۲۵ فروردین',
                    'title' => 'توزیع تسک',
                    'icon' => 'si-arrow-top-right-circle',
                    'description' => 'خانم قرائت اطلاعات تسک را ویرایش کرد',
                    'bullet-bg' => 'var(--primary)',
                    'line-bg' => 'var(--primary-30)',
                ],
                [
                    'class' => '',
                    'date' => '۲۵ فروردین',
                    'title' => 'خرید کاربر',
                    'icon' => 'si-shopping-bag-2',
                    'description' => 'خانم قرائت اطلاعات تسک را ویرایش کرد',
                    'bullet-bg' => 'var(--primary)',
                    'line-bg' => 'var(--primary-30)',
                ],
                [
                    'class' => '',
                    'date' => '۲۵ فروردین',
                    'title' => 'ارجاع',
                    'icon' => 'si-arrow-corner-cw-rt-r',
                    'description' => 'خانم قرائت اطلاعات تسک را ویرایش کرد',
                    'bullet-bg' => 'var(--primary)',
                    'line-bg' => 'var(--primary-30)',
                ],
                [
                    'class' => '',
                    'date' => '۲۵ فروردین',
                    'title' => 'ریکوئست',
                    'icon' => 'si-arrow-top-r',
                    'description' => 'خانم قرائت اطلاعات تسک را ویرایش کرد',
                    'bullet-bg' => 'var(--primary)',
                    'line-bg' => 'var(--primary-30)',
                ],
                [
                    'class' => '',
                    'date' => '۲۵ فروردین',
                    'title' => 'کد تخفیف',
                    'icon' => 'si-procent-circle',
                    'description' => 'خانم قرائت اطلاعات تسک را ویرایش کرد',
                    'bullet-bg' => 'var(--primary)',
                    'line-bg' => 'var(--primary-30)',
                ],
                [
                    'class' => '',
                    'date' => '۲۵ فروردین',
                    'title' => 'ارسال پیام',
                    'icon' => 'si-comment-text',
                    'description' => 'خانم قرائت اطلاعات تسک را ویرایش کرد',
                    'bullet-bg' => 'var(--primary)',
                    'line-bg' => 'var(--primary-30)',
                ],
                [
                    'class' => '',
                    'date' => '۲۵ فروردین',
                    'title' => 'کاربر جدید',
                    'icon' => 'si-user-plus',
                    'description' => 'خانم قرائت اطلاعات تسک را ویرایش کرد',
                    'bullet-bg' => 'var(--primary)',
                    'line-bg' => 'var(--primary-30)',
                ],
            ],
        ],
    ];
    $badges = [
        "<span class='badge xs rounded bg-primary text-white'>پیگیری</span>",
        "<span class='badge xs rounded bg-success text-white'>موفق</span>",
        "<span class='badge xs rounded bg-danger text-white'>ناموفق</span>",
        "<span class='badge xs rounded bg-warning text-white'><i class='si-eye'></i>۳۳</span>",
        "<span class='badge xs rounded bg-secondary text-white'>نظرات: ۵</span>"
        ];
@endphp

@foreach($data as $date)
    <div class="timeline-flow-parent">
        <div class="timeline-flow-heading">
            <span class="subtitle">{{ $date['date'] }}</span>
        </div>
        @foreach($date['items'] as $item)
            <div class="timeline-flow-row {{ $item['class'] ?? '' }}" style="--line-bg: {{ $item['line-bg'] }};--bullet-bg: {{ $item['bullet-bg'] }}">
                <div class="timeline-col w-fix gap-1">
                    <small class="microtitle">{{ $item['date'] }}</small>
                </div>
                <div class="timeline {{ $item['icon'] }}"></div>
                <div class="timeline-col content">
                    <span class="title md">{{ $item['title'] }}</span>
                    <div class="timeline-row lg-col">
                        <span class="badge sm rounded bg-secondary-5 parent-success--bg-text {{ $item['badge-class'] ?? '' }}">
                            <img class="avatar xs" src="{{ Vite::asset('resources/assets/img/demo/avatar/'.rand(1,22).'.png') }}" alt="">
                            {{ FAKER('full_name') }}
                        </span>
                        <div class="timeline-row justify-content-between flex-grow-1 lg-col">
                            <small class="subtitle">{{ $item['description'] }}</small>
                            <div class="timeline-row flex-wrap lg-gap-sm">
                                @for($i = 0;$i<=rand(0,5);$i++)
                                    {!! $badges[rand(0,4)] !!}
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endforeach
