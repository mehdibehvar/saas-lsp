<div class="list-row">
    <div class="content align-items-center">
        <div class="scrollable">
            <div class="list-col full">
                <div class="title md" title="{{ $unlockCondition->event->event }}">{{ $unlockCondition->event->name_fa }}</div>
                <span class="subtitle">{{ $unlockCondition->event->name_en }}</span>
            </div>
        </div>
        @php($targetUserItem = \App\Core\General\Services\BusinessEvent\TargetUsers::findUserItem($unlockCondition->event, $unlockCondition->user_id_column))
        <div
            class="list-col lg">{{ $targetUserItem->label }}</div>
        <div class="list-col">{{ $unlockCondition->title }}</div>
        <div class="list-col sm">{{ $unlockCondition->priority }}</div>
        <div class="d-flex align-items-center">
            <span class="row-icon btn-circle sm si-info" data-jsc="footer.footinfo"></span>
            <a href="" class="row-icon ha-show btn-circle sm si-trash" data-jsc="modal#action-modal"
               data-modal='{"action":"{{ safe_route('gamification.giftUnlockCondition.delete', $unlockCondition->id) }}","backurl":"{{ safe_route('gamification.giftUnlockCondition.list', $gift->id) }}","header":"حذف شرط","message":"آیا قصد دارید این شرط را حذف کنید؟","btn":"حذف"}'></a>
            <a href="{{ safe_route('gamification.giftUnlockCondition.edit', ['gift' => $gift->id, 'giftUnlockCondition' => $unlockCondition->id]) }}"
               class="row-icon btn-circle sm si-edit-3"></a>
        </div>
    </div>
    <div class="footer footinfo" style="display: none;">
        <div class="mt-3">
            @if($unlockCondition->condition)
                <p>{{ json_encode($unlockCondition->condition) }}</p>
            @endif
        </div>
    </div>
</div>
