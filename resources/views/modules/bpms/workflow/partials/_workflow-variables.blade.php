<div class="tab-content {{ $tab == 'variables' ? 'active' : '' }}">
    <div class="padding-x">
        @isset($workflow)
            @relativeInclude('_variable-form')
            @php($variables = $workflow->variables()->orderByDesc('id')->get())
            @if($variables->count() > 0)
                <div class="line-separator first">لیست متغیرها</div>
                <div class="row mx-0">
                    <div class="col overflow-x-scroll px-0">
                        @foreach($variables as $variable)
                            @relativeInclude('_variable-item')
                        @endforeach
                    </div>
                </div>
            @endif

        @else
            <div class="alert bg-warning">در ابتدا باید اطلاعات فرایند را وارد کنید.</div>
        @endif
    </div>
</div>
