<div class="tab-content edit-task {{ isset($currentTab) && $currentTab == 'edit-user' ? 'active' : '' }}">
    <div class="card h-100 gap-0">
        <div class="header py-3">
            <i class="icon si-user-r"></i>
            <span class="title">ویرایش اطلاعات کاربر</span>
        </div>

        <div>
            <div class="row">
                @include('modules.core.user.partials.user-info', ['user' => $task->user])
            </div>
        </div>

    </div>
</div>