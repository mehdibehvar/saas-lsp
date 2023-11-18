@foreach($timeline->getProgress() as $level => $progress)
    <div class="col-lg-12 progress-level {{ $level }} {{ !$timeline->isCurrentLevel($level) ? 'd-none' : '' }}">
        <div class="progress lg mt-4 mb-2 bg-white" style="--w: {{ $progress }}%">
            @if($progress >= 10)
                <span style="z-index: 9">{{ $timeline->findLevel($level)->toPersian() }}</span>
            @endif
            <div class="bg-primary-50"></div>
            <div class="tooltip fa-number">
                {{ $progress }}٪
            </div>
        </div>
        <span class="fs-15 fa-number">
            {{ $timeline->doneTaskCountInLevel($level) }} از {{ $timeline->taskCountInLevel($level) }}
        </span>
    </div>
@endforeach

