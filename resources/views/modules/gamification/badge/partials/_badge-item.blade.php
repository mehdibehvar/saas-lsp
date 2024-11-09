<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="info">
                <span class="title"><img src="{{ get_media_url($badge->icon) }}" alt="{{ $badge->name_fa }}"></span>
            </div>
            <div class="list-col full">
                <span class="title md">{{ $badge->name_fa }}</span>
                <small class="subtitle">{{ $badge->name_en }}</small>
            </div>
        </div>
        <div class="list-col sm fs-13 {{ $badge->is_active ? 'text-success' : 'text-danger' }}">{{ $badge->is_active ? 'فعال' : 'غیرفعال' }}</div>
        <div class="list-col sm fs-13 d-inline-block">
            <span class="text-primary">{{ $badge->badge_group }}</span>
            <span> - رتبه {{ $badge->order_in_group }}</span>
        </div>
        <div class="d-flex align-items-center">
            <span class="row-icon btn-circle sm si-info" data-jsc="footer.footinfo"></span>
            <a href="{{ safe_route('gamification.badge.edit', $badge->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
        </div>
    </div>
    <div class="footer footinfo" style="display: none;">
        <div class="mt-3">
            <h4 class="w-100 mb-2">{{ $badge->payload['title'] ?? '' }}</h4>
            <p>{!! $badge->payload['description'] ?? '' !!}</p>
        </div>
    </div>
</div>
