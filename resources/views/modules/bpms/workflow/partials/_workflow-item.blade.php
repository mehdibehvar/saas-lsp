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
                        <span class="dropdown" style="--theme:{{ COLOR_MAKER_LIGHT() }}" data-jsc="dropdown">
                        <i class="si-flag-2 first"></i>
                        {{ PERSIAN_NUMBER(rand(1,3)).' مرحله پایانی' }}
                        <i class="si-chevron-down-r"></i>
                        <div class="menu py-0">
                            <li style="background: {{ COLOR_MAKER_LIGHT() }}">تایید شده</li>
                            <li style="background: {{ COLOR_MAKER_LIGHT() }}">لغو شده</li>
                        </div>
                    </span>
                </div>
            </div>
        </div>
        <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
    </div>
</div>
