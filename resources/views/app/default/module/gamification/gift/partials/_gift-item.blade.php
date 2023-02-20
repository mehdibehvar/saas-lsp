<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="info">
                <span class="{{ $gift->gift_type->toIcon() }} fs-21"></span>
                <span class="fs-13 fw-600">{{ $gift->gift_type->toPersian() }}</span>
            </div>
            <div class="list-col full">
                <div class="list-col full">
                    <span class="title md">{{ $gift->title }}</span>
                    <small class="subtitle">
                        <img class="avatar sm d-none d-sm-inline" title="{{ $gift->creator->display_name }}"
                             src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}">
                        {{ $gift->creator->display_name }}
                    </small>
                </div>
            </div>
        </div>
        <div class="subtitle d-none d-lg-flex"><span class="text-primary">{{ number_format($gift->price_value) }}</span> <span class="fs-13">تومان</span></div>
        <div class="list-col sm fs-13 {{ $gift->is_active ? 'text-success' : 'text-danger' }}">{{ $gift->is_active ? 'فعال' : 'غیرفعال' }}</div>
        <div class="list-col sm fs-13">{{ $gift->organization->name_fa }}</div>
        <div class="d-flex align-items-center">
            <span class="row-icon btn-circle sm si-info" data-jsc="footer.footinfo"></span>
            <a href="{{ route('gamification.giftUnlockCondition.list', $gift->id) }}" class="row-icon btn-circle sm si-lock-2-opened-r"></a>
            <a href="{{ route('gamification.gift.edit', $gift->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
        </div>
    </div>
    <div class="footer footinfo" style="display: none;">
        <div class="mt-3">
            <p>{!! $gift->description ?? '' !!}</p>
        </div>
    </div>
</div>
