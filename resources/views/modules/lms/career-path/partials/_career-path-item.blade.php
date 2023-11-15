<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <i class="icon {{ FAKER('course_icon') }}" style="color: {{ COLOR_MAKER() }}"></i>
            <div class="list-col lg">
                <span class="title">{{ $careerPath->name_fa }}</span>
                <small class="subtitle">{{ $careerPath->name_en }}</small>
            </div>
            {!! rand(1,100) % 2 == 0 ? '<div class="separator si-layers-r text-success" title="این یک تمپلیت است"></div>' : '<div class="separator si-layers-r"></div>' !!}
            <div class="list-col sm">
                <span class="title">{{ to_persian($careerPath->careerPathItems()->count()) . ' دوره ' }}</span>
            </div>
            <div class="list-col md">
                <span class="title">
                    <span class="input-group w-100">
                        <span class="btn pt-2" style="max-width: inherit;width: 33.33% !important;">
                        {{ $careerPath->functional_products_count_in_persian }}
                        <span class="fw-700" style="color: #9d59f1">F</span>
                    </span>
                    <span class="btn pt-2" style="max-width: inherit;width: 33.33% !important;">
                        {{ $careerPath->soft_skill_products_count_in_persian }}
                        <span class="fw-700 text-warning-70">S</span>
                    </span>
                    <span class="btn pt-2" style="max-width: inherit;width: 33.33% !important;">
                        {{ $careerPath->technical_products_count_in_persian }}
                        <span class="fw-700 text-primary-70">T</span>
                    </span>
                    </span>
                </span>
            </div>
            <div class="list-col lg">
                <span class="title">
                    @if(rand(1,100) % 2 == 0)
                        <img class="avatar" src="{{ Vite::asset('resources/assets/img/demo/avatar').'/'.FAKER('avatar') }}"
                             alt=""> {{ FAKER('full_name') }}
                    @else
                        @include('Component::avatar-stack', ['count' => '', 'class' => '']) {{ PERSIAN_NUMBER(rand(1, 20)) . ' دانشجو' }}
                    @endif
                </span>
            </div>
        </div>
        <a target="_blank" href="{{ route('lms.career-path.edit', $careerPath->id) }}"
           class="row-icon btn-circle sm si-edit-3"></a>
    </div>
</div>
