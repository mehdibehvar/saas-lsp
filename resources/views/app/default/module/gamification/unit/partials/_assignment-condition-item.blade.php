<div class="list-row">
    <div class="content align-items-center">
        <div class="list-col flex-grow-1">{{ $assignmentCondition->event->name_fa }}</div>
        <div class="list-col sm">{{ $assignmentCondition->user_id_column }}</div>
        <div class="list-col sm">{{ $assignmentCondition->count }}</div>
        <div class="d-flex align-items-center">
            <span class="row-icon btn-circle sm si-info" data-jsc="footer.footinfo"></span>
            <a href="{{ route('gamification.unitAssignmentCondition.edit', ['unit' => $unit->id, 'unitAssignmentCondition' => $assignmentCondition->id]) }}"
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
