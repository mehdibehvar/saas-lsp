<div class="board-list toggle padding-x {{ isset($tasksSearchResult) ? 'active' : '' }}">
    <form method="post" action="{{ route('bpms.workflow.globallySearch') }}"
          class="board-list-header padding-y px-0" data-jsc="ajax-form"
          data-after-success="replace" data-target="#globally-search">
        @csrf
        <input type="hidden" name="type" value="{{ $type }}">
        <input class="sm b-0 bg-primary-30" type="text" name="s"
               placeholder="برای جستجو تایپ کن ..." value="{{ $searchKey ?? '' }}">
        <button class="sm btn-light-primary" type="button"
                onclick="toggleClass(this, '.board-list.toggle', 'active')">بستن</button>
    </form>

    @isset($tasksSearchResult)
        <div class="board-list-cards mx-0 px-0" data-simplebar data-simplebar-direction="rtl">
            @if($tasksSearchResult->isEmpty())
                <div class="card bg-primary-20">
                    <div class="content d-flex align-items-center justify-content-center">
                        <i class="card-icon si-alert-circle-r text-primary mt-4 fs-39"></i>
                        <h3 class="card-heading ">
                            {{ sprintf('برای "%s" تسکی یافت نشد', $searchKey) }}
                        </h3>
                    </div>
                </div>
            @else
                @foreach($tasksSearchResult as $task)
                    @relativeInclude('_task-item')
                @endforeach
            @endif
        </div>
    @else
        <img class="w-50 m-auto" src="{{  asset('img/icons/board-card.svg') }}" alt="">
    @endisset
    <div class="board-footer py-3 mt-auto">
        @if(isset($tasksSearchResult) && !$tasksSearchResult->isEmpty())
            <div class="t-subtitle text-primary-50 w-100 text-center justify-content-center">
                {{ $tasksSearchResult->count() }} تسک یافت شده
            </div>
        @endisset
    </div>
</div>
