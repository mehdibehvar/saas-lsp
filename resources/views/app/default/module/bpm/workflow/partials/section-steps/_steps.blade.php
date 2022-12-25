<div class="col-lg-3" style="padding-right: calc(var(--bs-gutter-x) * 1.5);">
    <div class="workflow-states vertical tabs">
        @foreach ($workflow->states as $state)
            {{--            {{ 'class="active"' }}--}}
            <div style="--theme: <?=COLOR_MAKER_LIGHT() ?>">
                <i class="si-arrows-move-2-r"></i>
                {{ $state->name_fa }}
            </div>
        @endforeach
        <div class="add">
            <i class="si-plus-r"></i>
            افزودن مرحله
        </div>
    </div>
</div>
