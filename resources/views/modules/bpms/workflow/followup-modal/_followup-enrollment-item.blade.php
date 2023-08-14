<div class="list-row grid {{ isset($notRelatedToTheTask) ? 'other-task d-none' : '' }}">
    <div class="content">
        <div class="status bg-primary-70"></div>
        <div class="scrollable">
            <div class="avatar-info xl me-0 ms-3">
                <img class="avatar ms-2" data-tooltip="{{ $followup->user->display_name }}"
                     src="{{ $followup->user->avatar }}">
            </div>
            <div class="list-col md">
                <span class="title">اقدامات کاربر</span>
                <small class="subtitle">{{ $followup->entity->title ?? $followup->entity->name_fa }}</small>
            </div>
            <img src="{{ $followup->entity->icon }}" class="separator"
                 alt="{{ $followup->entity->title ?? $followup->entity->name_fa }}">
            <div class="list-col xl">
                <p class="subtitle fa-number">{{ $followup->user->display_name }}
                    در {{ verta($followup->created_at)->format('%d %B Y') }} با پرداخت
                    مبلغ {{ number_format($followup->pay_amount) }} تومان
                    محصول {{ $followup->entity->title ?? $followup->entity->name_fa }} را خریداری کرد.</p>
            </div>
        </div>
        <span class="sm subtitle fa-number"
              data-tooltip="{{ verta($followup->created_at)->format('%d %B Y') }}">{{ $followup->created_at->diffForHumans() }}</span>
        @if($followup->success_probability)
            <div data-tooltip="{{ $followup->success_probability->toPersian() }}" class="radio-image info"
                 style="background-image: url({{ $followup->success_probability->toImage() }}) !important;opacity: 1 !important;right: calc(50% - 15px);bottom: -20%;cursor: default;"></div>
        @else
            <i class="si-minus-circle text-secondary-15" style="font-size: 36px" data-tooltip="تعیین نشده"></i>
        @endif
    </div>
</div>
