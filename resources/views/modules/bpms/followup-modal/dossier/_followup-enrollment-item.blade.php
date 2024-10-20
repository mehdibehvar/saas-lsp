<div class="list-row grid {{ isset($notRelatedToTheTask) ? 'other-task d-none' : '' }}">
    <div class="content">
        <div class="status bg-primary-70"></div>
        <div class="scrollable">
            <div class="avatar-info xl me-0 ms-3">
                <img class="avatar ms-2" data-tooltip="{{ $enrollment->user->display_name }}"
                     src="{{ $enrollment->user?->avatar_image_url ?? get_default_media(\App\Core\Media\Enums\MediaDefaultReplacementEnum::AVATAR) }}">
            </div>
            <div class="list-col">
                <span class="title">اقدامات کاربر</span>
                <small style="white-space: nowrap;overflow: hidden;"
                       class="subtitle">{{ $enrollment->entity->title ?? $enrollment->entity->name_fa }}</small>
            </div>
            <img src="{{ get_media_url($enrollment->entity->icon_single_color) }}" class="separator">
            <div class="list-col lg">
                <p class="subtitle fa-number">
                    در {{ nice_date($enrollment->created_at) }} با
                    مبلغ {{ number_format($enrollment->pay_amount) }} تومان
                    محصول {{ $enrollment->entity->title ?? $enrollment->entity->name_fa }} را خرید.</p>
            </div>
        </div>
        <span class="sm list-col" data-tooltip="{{ nice_remaining_time($enrollment->created_at) }}">
            <p class="subtitle fa-number">{{ nice_date($followup->created_at) }}</p>
            <p class="subtitle fa-number">ساعت {{ nice_date($followup->created_at, 'h:i') }}</p>
        </span>
        <i class="si-minus-circle text-secondary-15" style="font-size: 36px" data-tooltip="تعیین نشده"></i>
    </div>
</div>
