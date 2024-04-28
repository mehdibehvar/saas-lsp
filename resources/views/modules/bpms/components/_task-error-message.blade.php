پیش از این یک تسک تکراری با مشخصات زیر در سیستم ثبت شده است و امکان ثبت تکراری وجود ندارد  <br/>

{{ $duplicateTask->full_name }} / {{ $duplicateTask->mobile }} / {{ $duplicateTask->email }} <br/>

{{ $duplicateTask->workflow->name_fa }} : {{ $duplicateTask->current_state_position->toPersian() }}
: {{ $duplicateTask->getEntityTitle() }} <br/>

{{ sprintf('مسئول تسک: %s', $duplicateTask->owner?->display_name) }}

{{ sprintf('| %d پیگیری انجام شده <br />', $duplicateTask->followup_count) }}

{{ sprintf('آخرین پیگیری %s بوده است.', nice_date($duplicateTask->next_followup_date)) }}

<button type="button" class="btn btn-outline-danger py-3 sm me-auto"
        data-jsc="ajax-request" data-after-success="replace" data-target="#task-details"
        data-ajax='{"route":"{{ safe_route('bpms.workflow.followup.modal', $duplicateTask->id) }}"}'>
    <span>مشاهده تسک تکراری</span>
</button>
