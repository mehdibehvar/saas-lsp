<div class="board-list toggle padding-x {{ isset($tasksSearchResult) ? 'active' : '' }}">
    <form method="post" action="{{ route('bpms.workflow.globallySearch') }}"
          class="board-list-header padding-y px-0" data-jsc="ajax-form"
          data-after-success="replace" data-target="#globally-search-result">
        @csrf
        <input type="hidden" name="type" value="{{ $type }}">
        <input class="sm b-0 bg-primary-30" type="text" name="s"
               placeholder="برای جستجو تایپ کن ..." value="{{ $searchKey ?? '' }}">
        <button class="sm btn-light-primary" type="button"
                onclick="toggleClass(this, '.board-list.toggle', 'active')">بستن
        </button>
    </form>

    <div id="globally-search-result" class="d-flex h-100 w-100 flex-column">
        @relativeInclude('_globally-search-result')
    </div>

    <div class="board-footer py-3 mt-auto">
        @if(isset($tasksSearchResult) && !$tasksSearchResult->isEmpty())
            <div class="t-subtitle text-primary-50 w-100 text-center justify-content-center">
                {{ $tasksSearchResult->count() }} تسک یافت شده
            </div>
        @endisset
    </div>
</div>
