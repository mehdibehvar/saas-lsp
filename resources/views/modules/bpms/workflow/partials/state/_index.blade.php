<div class="tab-content {{ isset($tab) && $tab == 'states' ? 'active' : '' }}">
    <div class="padding-x">
        @isset($workflow)
            @relativeInclude('_state-form')
            @if($workflow->states->count() > 0)
                <div class="line-separator first">لیست فرایندها</div>
                <div class="row mx-0">
                    <div class="col overflow-x-scroll px-0">
                        @foreach($workflow->states as $state)
                            @relativeInclude('_state-item')
                        @endforeach
                    </div>
                </div>
            @endif
        @else
            <div class="alert bg-warning">در ابتدا باید اطلاعات فرایند را وارد کنید.</div>
        @endif
    </div>
</div>
