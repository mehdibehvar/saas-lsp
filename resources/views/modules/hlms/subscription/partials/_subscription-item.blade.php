<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="{{ $subscription->user?->avatar_image['url'] ?? '' }}"
                 alt="{{ $subscription->user->display_name }}">
            <div class="list-col md">
                <span class="title">{{ $subscription->user->display_name }}</span>
                <small class="subtitle">{{ $subscription->user->email }}</small>
            </div>
            <div class="list-col lg">
                <span class="title">{{ $subscription->entity->name_fa ?? '' }}</span>
            </div>
        </div>
        <div class="list-col sm fs-14 fw-700 {{ $subscription->is_active ? 'text-success' : 'text-danger' }}">
            {{ $subscription->is_active ? 'فعال' : 'غیرفعال' }}
        </div>
        <div class="list-col fs-13 sm">{{ $subscription->pay_amount ? number_format($subscription->pay_amount) : '' }}
            تومان
        </div>
        <div class="d-flex align-items-center">
            <span class="row-icon btn-circle sm si-chart-column-r"></span>
            <span data-jsc="footer.edit-form" class="row-icon btn-circle sm si-edit-3"></span>
            <a href="" class="row-icon ha-show btn-circle sm si-trash" data-jsc="modal#action-modal"
               data-modal='{"action":"{{ safe_route('hlms.subscription.delete', $subscription->id) }}","header":"حذف اشتراک","message":"آیا قصد دارید این اشتراک را حذف کنید؟","btn":"حذف"}'></a>
        </div>
    </div>
    <div class="footer edit-form" style="display: none;">
        <div class="mt-3">
            @relativeInclude('_subscription-form', ['subscription' => $subscription])
        </div>
    </div>
</div>
