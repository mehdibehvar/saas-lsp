<div class="tab-content open-task {{ isset($currentTab) && $currentTab == 'open-task' ? 'active' : '' }}">
    <div class="card h-100 bg-primary-15">
        <div class="header py-3 bg-primary-25">
            <i class="icon si-book-open-r"></i>
            <span class="title">تسک های کاربر</span>
        </div>
        <div class="d-flex flex-column gap-base">

            <label class="lg">تسک های باز</label>
            <div class="row align-content-stretch">
                @foreach($userOpenTasks as $task)
                    <div class="col-xxl-4 col-sm-6">
                        @include('modules.bpms.components._task-item', ['isSearchResult' => true])
                    </div>
                @endforeach
            </div>
        </div>

        <div class="d-flex flex-column gap-base mt-3">

            <label class="lg">تسک های بسته</label>
            <div class="row align-content-stretch">
                @foreach($userFinalTasks as $task)
                    <div class="col-xxl-4 col-sm-6">
                        @include('modules.bpms.components._task-item', ['isSearchResult' => true])
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>