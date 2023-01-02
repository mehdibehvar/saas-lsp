<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <i class="icon {{ FAKER('course_icon') }}" style="color: {{ FAKER('color') }}"></i>
            <div class="list-col md">
                <span class="title">{{ FAKER('department_fa') }}</span>
                <small class="subtitle">{{ FAKER('department_en') }}</small>
            </div>
            <img class="avatar lg" src="<?=app_asset_url('img/demo/avatar').'/'.FAKER('avatar') ?>" alt="">
            <div class="list-col">
                <span class="title">{{ FAKER('full_name') }}</span>
                <small class="subtitle">مدیر دپارتمان</small>
            </div>
            <div class="separator si-users-r"></div>
            <div class="list-col">
                <span class="title">{{ PERSIAN_NUMBER(rand(20,1000)).' کارمند' }}</span>
                <small class="subtitle">{{ PERSIAN_NUMBER(rand(2,100)).' موقعیت شغلی' }}</small>
            </div>
        </div>
        <a href="" class="row-icon btn-circle sm si-info"></a>
        <a href="{{ route('hr.team.edit', rand(1,100)) }}" class="row-icon btn-circle sm si-edit-3"></a>
    </div>
</div>
