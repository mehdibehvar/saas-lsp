<section class="md h-fit transparent drawer-section">
    <section class="transparent sticky-top drawer-section">
        <a href="#form" class="btn-primary w-100 d-none d-lg-inline-flex">ارسال پاسخ جدید</a>
        <section class="padding">
            <div class="section-cta">
                <div class="footer">
                    <div class="text">
                        <i class="icon {{ $topic->customType->payload['icon'] ?? 'si-user' }}"></i>
                        <span class="title">{{ $topic->customType->name_fa }}</span>
                    </div>
                    <div class="separator"></div>
                    <div class="text">
                        <span class="badge-warning sm">{{ $topic->replies->count() }}</span>
                        <span class="title">پاسخ</span>
                    </div>
                </div>
            </div>
        </section>
        @if(isset($relatedTopics) && $relatedTopics->count() > 0)
            <section>
                <div class="header">
                    <span class="title text-secondary-50">تاپیک‌های مرتبط</span>
                </div>
                <div class="content">
                    <div class="list hoverable-list inline">
                        @foreach($relatedTopics as $t)
                            <a href="{{ safe_route('okb.topic.screen', $t->id) }}">
                                <i class="icon si-chart-bar-r"></i>
                                <span class="">{{ $t->title }}
                            <span class="info">({{ $t->likes }} ♥)</span></span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    </section>
</section>
