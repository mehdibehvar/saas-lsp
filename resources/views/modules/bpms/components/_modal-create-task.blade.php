<div class="modal lg" id="create_task">
    <div class="card">
        <div class="header">
            <i class="icon si-plus-square"></i>
            <span>ایجاد تسک {{ $workflow->name_fa }}</span>
            <i class="close si-cross-r"></i>
        </div>
        <div class="content task-form-wrapper">
            @include('modules.bpms.components._task-form', ['task' => null])
        </div>
    </div>
</div>
