<div class="list-row hover-action">
    <div class="content">
        <div class="scrollable">
            <div class="separator {{ $question->is_descriptive ? 'si-chart-bar' : 'si-elements-2' }}"></div>
            <div class="list-col w-max-content">
                <span class="subtitle">{!! $question->question !!}</span>
            </div>
        </div>
        <div class="subtitle d-none d-sm-inline-flex">
            <div class="separator d-none d-md-flex {{ $question->is_active ? 'si-shield-check text-success' : 'si-shield' }}"></div>
            {{ $question->point }}
        </div>
        <a href="" class="row-icon ha-show btn-circle sm si-trash"></a>
        <a href="{{ route('core.question.edit', $question->id) }}" class="row-icon ha-show btn-circle sm si-edit-3"></a>
    </div>
</div>
