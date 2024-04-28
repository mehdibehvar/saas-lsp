<div class="list-row">
    <div class="content align-items-center">
        <div class="scrollable">
            <div class="list-col full">
                <div class="title md" title="{{ $assignmentCondition->event->event }}">{{ $assignmentCondition->event->name_fa }}</div>
                <span class="subtitle">{{ $assignmentCondition->event->name_en }}</span>
            </div>
        </div>
        @if(\App\Core\Platform\Event\Utilities\BusinessEventUtil::isAntiAction($assignmentCondition->event))
            <div
                class="list-col xl">{{ \App\Core\Platform\Event\Utilities\BusinessEventUtil::getLabelAntiAction($assignmentCondition->event) }}</div>
        @else
            <div
                class="list-col lg">{{ \App\Core\Platform\Event\Utilities\BusinessEventUtil::getCommentUserIdColumn($assignmentCondition->event, $assignmentCondition->user_id_column) }}</div>
            <div class="list-col sm">{{ $assignmentCondition->count }}</div>
            <div class="list-col sm">{{ $assignmentCondition->priority }}</div>
        @endif

        <div class="d-flex align-items-center">
            <span class="row-icon btn-circle sm si-info" data-jsc="footer.footinfo"></span>
            <a href="" class="row-icon ha-show btn-circle sm si-trash" data-jsc="modal#action-modal"
               data-modal='{"action":"{{ safe_route('gamification.unitAssignmentCondition.delete', $assignmentCondition->id) }}","backurl":"{{ safe_route('gamification.unitAssignmentCondition.list', $unit->id) }}","header":"حذف شرط","message":"آیا قصد دارید این شرط را حذف کنید؟","btn":"حذف"}'></a>
            <a href="{{ safe_route('gamification.unitAssignmentCondition.edit', ['unit' => $unit->id, 'unitAssignmentCondition' => $assignmentCondition->id]) }}"
               class="row-icon btn-circle sm si-edit-3"></a>
        </div>
    </div>
    <div class="footer footinfo" style="display: none;">
        <div class="mt-3">
            @if($assignmentCondition->condition)
                <p>{{ json_encode($assignmentCondition->condition) }}</p>
            @endif
        </div>
    </div>
</div>
