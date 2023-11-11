<div class="tab-content open-task {{ isset($currentTab) && $currentTab == 'open-task' ? 'active' : '' }}">
    <div class="card h-100 gap-0 pb-0">
        <div class="header py-3 bg-primary-30">
            <i class="icon si-book-open-r"></i>
            <span class="title">تسک های باز</span>
        </div>

        <div class="list-row-simple bg-primary-15 m-0">
            <div class="row align-content-stretch">
                @foreach($userOpenTasks as $task)
                    <div class="col-lg-4 col-md-6 col-12 h-100">
                        @include('modules.bpms.workflow.screen-partials._task-item', ['isSearchResult' => true])
                    </div>
                @endforeach

                <div class="col-12 my-5">
                    <div style="height: auto" class="line-separator bg-secondary h-auto p-0 my-0"></div>
                    <div class="header mt-3">
                        <h3 class="title">تسک های بسته</h3>
                    </div>
                </div>

                @foreach($userFinalTasks as $task)
                    <div class="col-lg-4 col-md-6 col-12 h-100">
                        @include('modules.bpms.workflow.screen-partials._task-item', ['isSearchResult' => true])
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</div>
