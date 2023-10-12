<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="{{ $user?->avatar_url  }}"
                 data-tooltip=" آیدی کاربر: {{ $user->id }}">
            <div class="list-col md">
                <span class="title">{{ $user?->real_name ?? $user?->display_ame }}
                    <small class="subtitle me-1">{{ !is_null($user?->mobile) ? to_persian($user->mobile) : ''}}</small>
                </span>
                <small class="subtitle">{{ $user?->email }}</small>
            </div>
            <div class="separator"></div>
            <div class="list-col">
                <span class="title">{{ $user->position?->name_fa }}</span>
                <small class="subtitle">ثبت نام در {{ $user->created_at_in_persian }}</small>
            </div>
        </div>
        @if(!$user->hasPosition('platform_owner'))
            <a href="{{ route('core.user.login-as', $user->id) }}"
               class="row-icon btn-circle sm si-user-arrow-right"
               data-tooltip="ورود به اکانت {{ $user->real_name }}"></a>
        @endif
        <span class="row-icon btn-circle sm si-shield-check"
              data-jsc="footer.collapse-content-role" data-tooltip="نقش کاربر"></span>
        <span class="row-icon btn-circle sm si-edit-3"
              data-jsc="footer.collapse-content-info" data-tooltip="ویرایش کاربر"></span>
        <a href="{{ route('core.user.resume.form', $user->id) }}"
           class="row-icon btn-circle sm si-clipboard-check" data-tooltip="رزومه"></a>
    </div>

    @relativeInclude('user-positions')
    @relativeInclude('user-info')
</div>
