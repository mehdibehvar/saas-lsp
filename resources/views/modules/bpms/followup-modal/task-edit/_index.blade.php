<div class="tab-content edit-task {{ isset($currentTab) && $currentTab == 'edit-task' ? 'active' : '' }}">
    <div class="card h-100 gap-0 pb-0">
        <div class="header py-3">
            <i class="icon si-procent-circle-r"></i>
            <span class="title">ویرایش تسک</span>
        </div>

        <div class="list-row-simple bg-white m-0">
            <div class="row task-form-wrapper">
                @include('modules.bpms.components._task-form',
                    [
                        'afterSuccess' => 'closure',
                        'actionData' => 'data-fn=reloadCurrentTask data-tab=edit-task'
                    ]
                )
            </div>
        </div>

    </div>
</div>
