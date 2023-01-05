<section class="sm h-fit transparent drawer-section">
    <section class="transparent sticky-top drawer-section">
        <section class="padding">
            <div class="section-cta">
                @php($modelData = config('support.model_map.'.$topic->entity->getTable()))
                <a href="{{ route($modelData['route'], $topic->entity->id) }}" class="video">
                    <i class="icon xl si-play-circle"></i>
                    <div class="text">
                        <span class="t-title md">مشاهده جلسه</span>
                        <span class="subtitle t-text text-secondary-70 truncate">{{ $topic->entity->{$modelData['property']} }}</span>
                    </div>
                </a>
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
    </section>
</section>
