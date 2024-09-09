<div class="header bg-primary-10 py-0 pe-0 ps-2">
    <div class="d-md-none d-sm-flex w-100">
        <div class="dropdown card-info levels">
            <div class="item active select dropdown-arrow">
                <span class="title fw-700 cursor-pointer">
                    {{ $timeline->currentLevel()->toPersian() }}
                    <span class="xs badge-primary bg-primary-30 rounded me-2">
                        {{ $timeline->openTaskCountInLevel($timeline->currentLevel()) }}
                    </span>
                </span>
            </div>
            <div class="menu">
                @foreach($timeline->levels() as $timelineLevel)
                    @if($timeline->isCurrentLevel($timelineLevel))
                        @continue
                    @endif
                    <span class="title fw-700 cursor-pointer level" data-target="{{ $timelineLevel->value }}">
                        {{ $timelineLevel->toPersian() }}
                        <span class="xs badge-danger rounded me-2">
                            {{ $timeline->openTaskCountInLevel($timelineLevel) }}
                        </span>
                    </span>
                @endforeach
            </div>
        </div>
        <div class="me-auto">
            <button class="btn-circle transparent si-search-r" type="button" data-tooltip="جستجو در همه تسک ها"
                    onclick="toggleClass(this, '.board-list.toggle', 'active');$('form input[name=s]').focus()"></button>
            <a class="btn-circle transparent si-grid-14-r me-auto" data-tooltip="نمایش ستونی"
               href="{{ safe_route('bpms.workflow.toScreen', ['type' => $type, 'mode' => 'columnar']) }}">
            </a>
        </div>
    </div>
    <div class="d-none d-md-flex w-100 align-items-center pe-2">
        <div>
            <button class="btn-circle transparent si-search-r" type="button" data-tooltip="جستجو در همه تسک ها"
                    onclick="toggleClass(this, '.board-list.toggle', 'active');$('form input[name=s]').focus()"></button>
            <a class="btn-circle transparent si-grid-14-r me-auto" data-tooltip="نمایش ستونی"
               href="{{ safe_route('bpms.workflow.toScreen', ['type' => $type, 'mode' => 'columnar']) }}">
            </a>
        </div>
        <div class="card-info me-auto levels">
            @foreach($timeline->levels() as $timelineLevel)
                <span class="item cursor-pointer {{ $timeline->isCurrentLevel($timelineLevel) ? 'active bg-primary-20' : '' }}"
                      data-target="{{ $timelineLevel->value }}"
                      style="{{ $timelineLevel->isDelayed() ? '--color-active: var(--danger)' : '' }}">
                    @if($timelineLevel->isDelayed())
                        <i class="icon si-clock-zzz-r"></i>
                    @endif
                    <span class="title fw-700">
                        {{ $timelineLevel->toPersian() }}
                        <span class="xs rounded me-2 {{ $timelineLevel->isDelayed() ? 'badge-danger' : 'badge-primary bg-primary-30' }}">
                            {{ $timeline->openTaskCountInLevel($timelineLevel) }}
                        </span>
                    </span>
                </span>
            @endforeach
        </div>
    </div>
</div>
