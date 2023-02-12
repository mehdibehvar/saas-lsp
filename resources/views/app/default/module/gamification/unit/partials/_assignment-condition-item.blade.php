<div class="list-row">
    <div class="content">
{{--        <div class="scrollable">
            <div class="info position-relative">
                <span class="{{ $unit->type->toClass() }} position-absolute" style="right: -5px; bottom: -10px">
                    <i class="{{ $unit->type->toIcon() }} py-2 py-md-0"></i>
                 </span>
                <span class="title">{!! $unit->icon_code !!}</span>
            </div>
            <div class="list-col full">
                <span class="title md">{{ $unit->name_fa }}</span>
                <small class="subtitle">{{ $unit->name_en }}</small>
            </div>
        </div>--}}
        <div class="list-col sm">{{ $assignmentCondition->event }}</div>
        <div class="list-col sm">{{ $assignmentCondition->user_id_column }}</div>
        <div class="list-col sm">{{ $assignmentCondition->count }}</div>
        <div class="d-flex align-items-center">
            <span class="row-icon btn-circle sm si-info" data-jsc="footer.footinfo"></span>
            <a class="row-icon btn-circle sm si-edit-3"></a>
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
