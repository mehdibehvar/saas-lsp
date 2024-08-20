<section>
    <div class="header p-0 card-info sticky-header">
        <div class="item w-100">
            <div class="text">
                <span class="title justify-content-end">ajaxform</span>
            </div>
        </div>
    </div>
    <div class="content">
        <form class="ajax-form mt-2" method="post" action="{{ route('core.bank.account.save') }}" data-jsc="ajax-form"
            data-after-success="reset">
            @csrf
            <input name="mobile" value="09927163352">
            <div class="row my-3 align-items-center">
                <div class="col-12">
                    <button type="submit" class="btn-primary px-5">ذخیره و ارسال</button>
                </div>
            </div>
        </form>
        <form class="ajax-form mt-2" method="Get" action="{{route('v3.auth.setting')}}" data-jsc="ajax-form"
            data-after-success="reset">
            @csrf
            <input name="email" value="mehdibehvar@gmail.com">
            <div class="row my-3 align-items-center">
                <div class="col-12">
                    <button type="submit" class="btn-primary px-5">ذخیره و ارسال</button>
                </div>
            </div>
        </form>
        <h1>ajax request</h1>
        <div class="input-group">
            <label>کاربر</label>
            <select name="user" class="select2-template" data-template="users"
                data-ajax_url="{{ route('core.user.getForSelect') }}" data-jsc="ajax-request-onChange"
                data-after-success="replace" data-target=".task-form-wrapper"
                data-ajax_request='{"route":"{{ route('bpms.workflow.task.updateForm', '1') }}"}'>

            </select>
        </div>
        <div class="mt-3">
            <button class="btn" data-jsc="ajax-request" data-before-send="modalLoading"
                    data-after-success="closure" data-fn="afterLoadTaskModal" data-target="#task-details"
                data-ajax='{"route": "{{ route('bpms.workflow.followup.modal', ['task' => 1]) }}"}'>
                data ajax request
            </button>
            <div id="task-details"></div>
        </div>
    </div>
</section>
