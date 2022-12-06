<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
                <small class="subtitle">{{ $workflow->name_en }}</small>
            </div>
            <div class="list-col full">
                <div class="workflow-states">
                    @foreach ($workflow->states as $state)
                    <span style="--theme: {{ $state->color }}">
                                                {{ $state->name_fa }}
{{--                                                <i class="icon si-chevron-left-r"></i>--}}
                                                <i class="{{ $state->icon }}"></i>
                                            </span>
                    @endforeach
                </div>
            </div>
        </div>
        <a href="" class="row-icon btn-circle sm si-user-arrow-right" title="<?='ورود به اکانت '.FAKER('full_name') ?>"></a>
        <a href="" class="row-icon btn-circle sm si-credit-card"></a>
        <a href="" class="row-icon btn-circle sm si-shield-check"></a>
        <a href="{{ route('bpm.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
    </div>
</div>
