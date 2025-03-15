<div class="board-list toggle padding-x {{ isset($tasksSearchResult) ? 'active' : '' }}"
    style="z-index: 99;{{ isset($position) && 'right' == $position ? 'left: auto;right: -1rem;' : '' }}">
    <form method="post" action="{{ safe_route('bpms.workflow.globallySearch') }}"
          class="board-list-header padding-y px-0 gap-2" data-jsc="ajax-form"
          data-after-success="closure" data-fn="afterGloballySearch"
          data-target="#globally-search-result">
        @csrf
        <input type="hidden" name="type" value="{{ $type }}">
        <input type="hidden" name="showAny" value="1">
        <div class="input-group sm solid bg-primary-30">
            <input class="bg-transparent sm" type="text" name="s"
                   placeholder="برای جستجو تایپ کن ..." value="{{ $searchKey ?? '' }}">
            <button class="transparent icon hoverable si-search-r" type="submit"></button>
        </div>
        <button class="sm icon-base-size btn-square btn-white si-cross-r" type="button"
                onclick="toggleClass(this, '.board-list.toggle', 'active');$('form input[name=s]').focus()">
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
