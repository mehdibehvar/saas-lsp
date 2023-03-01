{{--TODO: replace user avatar with demo--}}
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            @if($resource->entity instanceof \App\Core\User\Entities\User)
                <img class="avatar lg" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}"
                     alt="{{ $resource->entity->real_name }}">
                <div class="list-col full">
                    <small class="subtitle">{{ $resource->entity->display_name }}</small>
                </div>
            @elseif($resource->entity instanceof \App\Modules\Support\Entities\Topic)
                <i class="si-note-2-text-r d-inline-block ms-3 fs-30"></i>
                <div class="list-col full">
                    <small class="subtitle">{{ $resource->entity->title }}</small>
                </div>
            @elseif($resource->entity instanceof \App\Modules\LMS\Product\Entities\Product)
                <i class="si-box-r d-inline-block ms-3 fs-30"></i>
                <div class="list-col full">
                    <small class="subtitle">{{ $resource->entity->title }}</small>
                </div>
            @endif
        </div>
        <div class="list-col md">{{ $resource->persian_type }} جدید</div>
        <div class="list-col sm">{{ $resource->expired_at ? verta($resource->expired_at)->format('Y-m-d') : 'بدون تاریخ انقضا' }}</div>
        <div class="list-col sm">{{ verta($resource->created_at)->format('Y-m-d') }}</div>
    </div>
</div>
