<img class="avatar lg" src="{{ $user?->avatar_image['url'] ?? ''  }}"
     data-tooltip=" آیدی کاربر: {{ $user?->id }}">
<div class="list-col md">
                <span class="title">{{ $user?->real_name ?? $user?->display_name }}
                    <small class="subtitle me-1">{{ !is_null($user?->mobile) ? to_persian($user->mobile) : ''}}</small>
                </span>
    <small class="subtitle">{{ $user?->email }}</small>
</div>
