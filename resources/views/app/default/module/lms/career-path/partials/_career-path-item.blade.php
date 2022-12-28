<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <i class="icon {{ FAKER('course_icon') }}" style="color: {{ COLOR_MAKER() }}"></i>
            <div class="list-col lg">
                <span class="title">{{ FAKER('career-path-fa') }}</span>
                <small class="subtitle">{{ FAKER('career-path-en') }}</small>
            </div>
            {!! rand(1,100) % 2 == 0 ? '<div class="separator si-layers-r text-success" title="این یک تمپلیت است"></div>' : '<div class="separator si-layers-r"></div>' !!}
            <div class="list-col sm">
                <span class="title">{{ PERSIAN_NUMBER(rand(1, 20)) . ' دوره' }}</span>
            </div>
            <div class="separator text" title="" style="--content:'T';--color: var(--primary-70)"></div>
            <div class="list-col xs">
                <span class="title">{{ PERSIAN_NUMBER(rand(30, 200)) }}</span>
            </div>
            <div class="separator text" title="" style="--content:'S';--color: var(--warning-70)"></div>
            <div class="list-col xs">
                <span class="title">{{ PERSIAN_NUMBER(rand(30, 200)) }}</span>
            </div>
            <div class="separator text" title="" style="--content:'F';--color: var(--danger-70)"></div>
            <div class="list-col xs">
                <span class="title">{{ PERSIAN_NUMBER(rand(30, 200)) }}</span>
            </div>
            <div class="list-col lg">
                <span class="title">
                    @if(rand(1,100) % 2 == 0)
                        <img class="avatar" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}"
                             alt=""> {{ FAKER('full_name') }}
                    @else
                        @include('AppComponent::avatar-stack', ['count' => '', 'class' => '']) {{ PERSIAN_NUMBER(rand(1, 20)) . ' دانشجو' }}
                    @endif
                </span>
            </div>
        </div>
        <a target="_blank" href="{{ route('lms.career.path.edit', rand(1,100)) }}"
           class="row-icon btn-circle sm si-edit-3"></a>
    </div>
</div>
