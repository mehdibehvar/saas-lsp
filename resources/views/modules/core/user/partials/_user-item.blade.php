<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <x-user-info :user="$user"></x-user-info>
            <div class="separator"></div>
            <div class="list-col">
                <span class="title">{{ $user->position?->name_fa }}</span>
                <small class="subtitle">ثبت نام در {{ $user->created_at_in_persian }}</small>
            </div>
        </div>
        @if(!$user->hasPosition('platform_owner'))
            <a href="{{ safe_route('core.user.login-as', $user->id) }}" class="row-icon btn-circle sm si-user-arrow-right"
                data-tooltip="ورود به اکانت {{ $user->real_name }}"></a>
        @endif
        @if(has_min_access(\App\Core\Access\Enums\RoleLevel::Manager, 'user'))
            <span class="row-icon btn-circle sm si-shield-check" data-jsc="footer.collapse-content-role"
                  data-tooltip="نقش کاربر"></span>
        @endif
        <span class="row-icon btn-circle sm si-edit-3" data-jsc="footer.collapse-content-info"
            data-tooltip="ویرایش کاربر"></span>
        <a href="{{ safe_route('core.user.resume.form', $user->id) }}" class="row-icon btn-circle sm si-clipboard-check"
            data-tooltip="رزومه"></a>
    </div>

    @if(has_min_access(\App\Core\Access\Enums\RoleLevel::Manager, 'user'))
        @relativeInclude('user-positions')
    @endif
    <div class="footer collapse-content-info">
        <div class="card-inline row justify-content-between align-items-start">
            @relativeInclude('user-info')
        </div>
    </div>
</div>