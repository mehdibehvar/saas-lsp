<section class="sm h-fit transparent drawer-section">
    <section class="transparent sticky-top drawer-section">
        <section class="padding">
            <div class="section-cta">
                @if($topic->entity)
                    @php($modelData = config('support.model_map.'.$topic->entity->getTable()))
                    <a href="{{ route($modelData['route'], $topic->entity->id) }}" class="video">
                        <i class="icon xl si-play-circle"></i>
                        <div class="text">
                            <span class="t-title md">مشاهده جلسه</span>
                            <span class="subtitle t-text text-secondary-70 truncate">{{ $topic->entity->{$modelData['property']} }}</span>
                        </div>
                    </a>
                @else
                    <div class="video">
                        <i class="icon xl si-play-circle"></i>
                        <div class="text">
                            <span class="t-title md">نامشخص</span>
                        </div>
                    </div>
                @endif
                <div class="footer">
                    <div class="text">
                        <i class="icon si-play"></i>
                        <span class="title">{{ $topic->status->toPersian() }}</span>
                    </div>
                    <div class="separator"></div>
                    <div class="text">
                        <span class="badge-warning sm">{{ $topic->replies->count() }}</span>
                        <span class="title">پاسخ</span>
                    </div>
                </div>
            </div>
        </section>
        @if(! $topic->isClosed())
            <a href="#" class="btn-danger w-100 d-none d-lg-inline-flex" data-jsc="modal#action-modal"
               data-modal='{"action":"{{ route('support.topic.close', $topic->id) }}","header":"بستن تاپیک","message":"آیا قصد دارید این تاپیک را ببندید؟","btn":"بستن"}'>بستن
                تاپیک</a>
        @endif
        <a href="#form" class="btn-primary w-100 d-none d-lg-inline-flex">ارسال پاسخ جدید</a>
        @if($relatedTopics->count() > 0)
            <section>
                <div class="header">
                    <span class="title text-secondary-50">تاپیک‌های مرتبط</span>
                </div>
                <div class="content">
                    <div class="list hoverable-list inline">
                        @foreach($relatedTopics as $t)
                            <a href="{{ route('support.topic.screen', $t->id) }}">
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
