@if($isValidEntity)
    <a href="{{ safe_route($entityRouteData['route'], $entityRouteData['params']) }}" class="video">
        <i class="icon xl si-play-circle"></i>
        <div class="text">
            <span class="t-title md">مشاهده جلسه</span>
            @if($entityRouteData['property'])
                <span class="subtitle t-text text-secondary-70 truncate">{{ $topic->entity->{$entityRouteData['property']} }}</span>
            @endif
        </div>
    </a>
@else
    <div class="video">
        <i class="icon xl si-play-circle"></i>
        <div class="text">
            <span class="t-title md">نامشخص</span>
        </div>
    </div>
@endif
