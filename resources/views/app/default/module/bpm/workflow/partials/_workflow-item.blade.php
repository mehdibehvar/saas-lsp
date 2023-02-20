<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
                <small class="subtitle">{{ $workflow->name_en }}</small>
            </div>
            <div class="list-col full flex-row">
                <div class="workflow-states">
                    @foreach ($workflow->states as $state)
                    <span style="--theme: {{ $state->color }}">
                                                {{ $state->name_fa }}
{{--                                                <i class="icon si-chevron-left-r"></i>--}}
                                                <i class="{{ $state->icon }}"></i>
                                            </span>
                    @endforeach
                </div>
                <div class="workflow-states me-4">
                                        <span class="dropdown" style="--theme:{{ COLOR_MAKER_LIGHT() }}" data-jsc="dropdown">
                                            <i class="si-flag first"></i>
                                            {{ PERSIAN_NUMBER(rand(1,3)).' مرحله پایانی' }}
                                            <i class="si-chevron-down-r"></i>
                                            <div class="menu">
                                                <li>تایید شده</li>
                                                <li>لغو شده</li>
                                            </div>
                                            </span>
                </div>
            </div>
        </div>
        <a href="{{ route('bpm.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
    </div>
</div>
