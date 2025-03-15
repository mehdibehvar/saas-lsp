@isset($tasksSearchResult)
        @if($tasksSearchResult->isEmpty())
            <div class="board-list-cards mx-0 px-0" data-simplebar data-simplebar-direction="rtl">
                <div class="card bg-primary-20">
                    <div class="content d-flex align-items-center justify-content-center">
                        <i class="card-icon si-alert-circle-r text-primary mt-4 fs-39"></i>
                        <h3 class="card-heading ">
                            {{ sprintf('برای "%s" تسکی یافت نشد', $searchKey) }}
                        </h3>
                    </div>
                </div>
            </div>
        @else
            <div class="board-list-cards mx-0 px-0" data-simplebar data-simplebar-direction="rtl"
                 id="globally-search" data-jsc="ajax-infinite-scroll" data-method="POST" data-page="2"
                 data-after-success="append" data-target="#globally-search .simplebar-content"
                 data-ajax='{"route":"{{ safe_route('bpms.workflow.globallySearch', request()->only('s', 'type', 'showAny')) }}"}'>
                @foreach($tasksSearchResult as $task)
                    @relativeInclude('_task-item', ['isSearchResult' => true])
                @endforeach
            </div>
        @endif
    </div>
@else
    <img class="w-50 m-auto" src="{{  Vite::asset('resources/assets/img/icons/board-card.svg') }}" alt="">
@endisset
