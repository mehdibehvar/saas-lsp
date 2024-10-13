<div class="col-lg-7 d-flex align-items-center gap-3">
    @if(!$timelineStats->noSale())
        <button class="btn-light-primary sm btn-circle dropdown right">
            <i class="si-menu-r"></i>
            <span class="menu xl">
            @foreach($timelineStats->successfulTasks() as $task)
                <span>
                    <img class="avatar xl" src="{{ $task->user?->avatar_image_url ?? get_default_media(\App\Core\Media\Enums\MediaDefaultReplacementEnum::AVATAR) }}" alt="">
                    <span class="d-flex flex-column align-items-start">
                        <span class="title fw-600">{{ $task->full_name }} <span
                            class="text-secondary-60">({{ $task->entity_title }})</span></span>
                        <span class="subtitle pt-2 fa-number">
                            @if($task->income)
                                <span>{{ number_format($task->income) }} تومان</span>
                                <span> - </span>
                            @endif
                            @if($task->paid_at)
                                <span>{{ nice_date($task->paid_at) }}</span>
                            @endif
                        </span>
                    </span>
                </span>
            @endforeach
        </span>
        </button>
    @endif
    @if($timelineStats->noSale())
        <img style="width:32px" src="{{ Vite::asset('resources/assets/img/face/bad.svg') }}" alt="sad">
        <span class="t-title">امروز فروشی نداشتی!</span>
    @else
        <span class="t-title fa-number">{{ $timelineStats->successfulTasksCount() }} فروش موفق در امروز</span>
        @if($timelineStats->successfulTotalIncome())
            <span class="t-subtitle">{{ number_format($timelineStats->successfulTotalIncome()) }} میلیون تومان</span>
        @endif
    @endif
</div>
<div class="col-lg-5 d-flex justify-content-end">
    <span class="t-title fa-number">
        @if($timeline->currentLevel()->isDelayed())
            {{ $timeline->openTaskCountInLevel($timeline->currentLevel()) }} تسک عقب افتاده دیگه داری!
        @else
            {{ $timeline->openTaskCountInLevel($timeline->currentLevel()) }} تسک دیگه برای {{ $timeline->currentLevel()->toPersian() }} داری!
        @endif
    </span>
</div>
