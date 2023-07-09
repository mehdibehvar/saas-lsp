<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="{{ Gravatar::get($user?->email) }}"
                 alt="{{ $user->real_name }}">
            <div class="list-col">
                <span class="title">{{ $user->real_name }}</span>
                <small class="subtitle">ثبت نام در {{ $user->created_at_in_persian }}</small>
            </div>
            <div class="separator"></div>
            <div class="list-col">
                <span class="title">نقش کاربری:</span>
                <small class="subtitle">{{ $user->roles_in_string }}</small>
            </div>
            <div class="list-col">
                <span class="title">{{ $user->mobile }}</span>
                <small class="subtitle">{{ $user->email }}</small>
            </div>
            {{--            <div class="list-col">--}}
            {{--                <small class="title">seo</small>--}}
            {{--                <small class="subtitle">google</small>--}}
            {{--            </div>--}}
        </div>
        <a href="" class="row-icon btn-circle sm si-user-arrow-right" title="ورود به اکانت {{ $user->real_name }}"></a>
        <a href="" class="row-icon btn-circle sm si-credit-card"></a>
        <a href="" class="row-icon btn-circle sm si-shield-check"></a>
        <a href="" class="row-icon btn-circle sm si-edit-3"></a>
    </div>
</div>
