<div class="content">
    @if($user->allTokens->count() > 0)
        @foreach($user->transformedTokens() as $token)
            <div class="list-row">
                <div class="content">
                    <div class="scrollable">
                        <img src="{{ $token->thumbnail }}" alt="windows" class="avatar lg border-radius-0">
                        <div class="list-col md">
                    <span class="title">{{ $token->os }}</span>
                            <small class="subtitle">{{ $token->ip }}</small>
                        </div>
                        <div class="separator"></div>
                        <div class="list-col">
                            @if($token->is_active)
                                <span class="title text-success">فعال</span>
                            @else
                                <span class="title text-warning">منقضی شده</span>
                            @endif
                        </div>
                        <div class="separator"></div>
                        <div class="list-col lg">
                            <span class="subtitle fw-600">تاریخ ایجاد: <small>{{ nice_date($token->created_at, 'H:m - %d %B Y') }}</small> </span>
                            <span class="subtitle fw-600">آخرین فعالیت: <small>{{ nice_date($token->last_used_at, 'H:m - %d %B Y') }}</small></span>
                        </div>
                    </div>
                    @if($token->is_active)
                        <a href="#" data-jsc="ajax-request" data-after-success="refresh" data-confirm="1"
                           data-ajax='{"route":"{{ safe_route('access-token.logout') }}","token":"{{ $token->token }}"}'>
                            <i class=" row-icon btn-circle sm si-sign-out" data-tooltip="خروج"></i>
                        </a>
                    @endif
                </div>
            </div>
        @endforeach
    @else
        <div class="alert-warning">این کاربر هیچ توکن فعالی ندارد.</div>
    @endif
</div>
