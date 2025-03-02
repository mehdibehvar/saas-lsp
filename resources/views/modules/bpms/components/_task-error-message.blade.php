<div class="custom-error alert bg-danger mt-1">
    پیش از این یک تسک تکراری با مشخصات زیر در سیستم ثبت شده است و امکان ثبت تکراری وجود ندارد  <br/>

    {{ $duplicatedTask->full_name }} / {{ $duplicatedTask->mobile }} / {{ $duplicatedTask->email }} <br/>

    {{ $duplicatedTask->workflow->name_fa }} : {{ $duplicatedTask->current_state_position->toPersian() }}
    : {{ $duplicatedTask->entity_title }} <br/>

    {{ sprintf('مسئول تسک: %s', $duplicatedTask->owner?->display_name) }}

    {{ sprintf('| %d پیگیری انجام شده', $duplicatedTask->followup_count) }} <br />

    {{ sprintf('آخرین پیگیری %s بوده است.', nice_date($duplicatedTask->next_followup_date)) }}

    <button type="button" class="btn btn-outline-danger py-3 sm me-auto"
            data-jsc="ajax-request" data-after-success="closure"
            data-fn="afterLoadTaskModal" data-target="#task-details" data-before-send="taskModalLoading"
            data-ajax='{"route":"{{ safe_route('bpms.workflow.followup.modal', $duplicatedTask->id) }}"}'>
        <span>مشاهده تسک تکراری</span>
    </button>

</div>
