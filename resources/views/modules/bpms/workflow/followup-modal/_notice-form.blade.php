<form class="message-form content d-none" method="POST" action="{{ route('bpms.workflow.followup.sendMessage', $task->id) }}"
      data-jsc="ajax-form" data-after-success="closure" data-fn="reloadCurrentTask" data-tab="notices">
    @csrf

    @php($customVariableKeys = ['user.id', 'user.display_name', 'user.email', 'user.mobile'])
    @include('modules.core.notification.partials._notification-global-section-form', ['notificationMessage' => null, 'hasMessageTemplete' => true, 'customVariableKeys' => $customVariableKeys])

    <div class="col-12 mt-4">
        <div class="row align-items-center">
            <div class="col-8 me-xxl-0 d-flex">
                <label class="float-xxl-start"><input type="checkbox" class="switch">مطمئن هستید؟</label>
            </div>
            <div class="col-4 d-flex">
                <button class="btn-success sm px-5 me-auto">ارسال</button>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="line-separator first p-0 mt-0"></div>
    </div>

</form>

@stack('scripts')
