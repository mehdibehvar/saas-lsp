<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <i class="icon {{ FAKER('course_icon') }}" style="color: {{ FAKER('color') }}"></i>
            <div class="list-col md">
                <span class="title">{{ FAKER('employees_position_fa') }}</span>
                <small class="subtitle">{{ FAKER('employees_position_en') }}</small>
            </div>
            <div class="separator si-folder-r"></div>
            <div class="list-col md">
                <span class="title">{{ FAKER('employees_position_fa') }}</span>
                <small class="subtitle">{{ FAKER('employees_position_en') }}</small>
            </div>
            <div class="separator si-dollar-circle-r"></div>
            <div class="list-col">
                <span class="title">{{ PERSIAN_NUMBER(rand(3,6)).' تا '.PERSIAN_NUMBER(rand(7,25)).' میلیون حقوق' }}</span>
                <small class="subtitle">{{ 'برای '.PERSIAN_NUMBER(rand(100,350)).' ساعت کار' }}</small>
            </div>
        </div>
        @if(rand(1,2) == 1)
            <span class="title text-success">استخدام فعال</span>
        @else
            <span class="title">استخدام غیرفعال</span>
        @endif
        <a href="" class="row-icon btn-circle sm si-info"></a>
        <a href="" class="row-icon btn-circle sm si-edit-3"></a>
    </div>
</div>
