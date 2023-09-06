<?php
    $icon = '';
    if($review->rate == 5){
        $icon = '<i class="si-emotion-happy fs-30 text-success-70"></i>';
    }
    else if($review->rate == 4){
//        $icon = '<i class="si-emotion-neutral fs-30 text-secondary-70"></i>';
        $icon = '<i class="si-emotion-smile fs-30 text-primary-70"></i>';
    }
    else if($review->rate == 3){
//        $icon = '<i class="si-emotion-sad fs-30 text-warning-70"></i>';
        $icon = '<i class="si-emotion-neutral fs-30 text-secondary-70"></i>';
    }
    else if($review->rate == 2){
        $icon = '<i class="si-emotion-sad fs-30 text-warning-70"></i>';
    }
    else if($review->rate == 1){
//        $icon = '<i class="si-emotion-smile fs-30 text-secondary-70"></i>';
        $icon = '<i class="si-emotion-angry fs-30 text-danger-70"></i>';
    }
?>
<div class="col-lg-3">
    <div class="list-row mb-0 h-100">
        <div class="content flex-column justify-content-center align-items-center text-center h-100" style="gap: calc(var(--base-gutter) / 2)">
            <img class="avatar lg" src="{{ $review->user->avatar_url }}"
                 alt="{{ $review->user->display_name != null ? $review->user->display_name : $review->user->real_name }}">
            <span class="t-title">{{ $review->user->display_name != null ? $review->user->display_name : $review->user->real_name }}</span>
            <small class="t-subtitle">{{ \App\Core\General\Utilities\DateTime::toJalaliWithPersianNumber($review->created_at) }}</small>
            <div class="actions">{!! $icon !!}</div>
        </div>
    </div>
</div>
