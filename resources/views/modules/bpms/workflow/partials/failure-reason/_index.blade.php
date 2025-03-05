<div class="tab-content {{ isset($tab) && $tab == 'failureReason' ? 'active' : '' }}">
    <div class="padding-x">
        @isset($workflow)
            @relativeInclude('_failure-reason-form')
            @if($workflow->failureReasons->count() > 0)
                <div class="line-separator first">دلایل شکست</div>
                <div class="row mx-0">
                    <div class="col overflow-x-scroll px-0">
                        @foreach($workflow->failureReasons as $failureReason)
                            @relativeInclude('_failure-reason-item')
                        @endforeach
                    </div>
                </div>
            @endif
        @else
            <div class="alert bg-warning">{{ trans('bpms::view.workflow_data_not_exists') }}</div>
        @endisset
    </div>
</div>
