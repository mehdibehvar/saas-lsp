<div class="list-row hover-action">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="{{ get_media_url($persona->storage_image, '', \App\Core\Media\Enums\MediaConversionEnum::MEDIUM_THUMBNAIL) }}" alt="{{ $persona->name }}">
            <div class="list-col md">
                <span class="title">{{ $persona->name }}</span>
                <span class="subtitle">{{ $persona?->public_name }}</span>
            </div>
            <div
                class="separator d-none d-md-flex {{ $persona->is_active ? 'si-shield-check text-success' : 'si-shield' }}"></div>
            <div class="list-col lg d-none d-md-flex">
                <span class="subtitle">{!! $persona->description !!}</span>
            </div>
        </div>
        <a href="{{ safe_route('core.persona.quiz', $persona->id) }}" class="row-icon ha-show btn-circle sm si-question"
           title="سوالات"></a>
        <a href="" class="row-icon ha-show btn-circle sm si-trash" data-jsc="modal#action-modal"
           data-modal='{"action":"{{ safe_route('core.persona.delete', $persona->id) }}","backurl":"{{ safe_route('core.persona.list') }}","header":"حذف پرسونا","message":"آیا قصد دارید این پرسونا را حذف کنید؟","btn":"حذف"}'></a>
        <a href="{{ safe_route('core.persona.edit', $persona->id) }}" class="row-icon ha-show btn-circle sm si-edit-3"></a>
    </div>
</div>
