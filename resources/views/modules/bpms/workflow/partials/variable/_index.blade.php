<div class="tab-content {{ isset($tab) && $tab == 'variables' ? 'active' : '' }}">
    <div class="padding-x">
        @isset($workflow)
            @relativeInclude('_variable-form')
            @if($workflow->variables->count() > 0)
                <div class="line-separator first">لیست متغیرها</div>
                <div class="row mx-0">
                    <div class="col overflow-x-scroll px-0">
                        @foreach($workflow->variables as $variable)
                            @relativeInclude('_variable-item')
                        @endforeach
                    </div>
                </div>
            @endif
        @else
            <div class="alert bg-warning">{{ trans('bpms::view.workflow_data_not_exists') }}</div>
        @endif
    </div>
</div>
