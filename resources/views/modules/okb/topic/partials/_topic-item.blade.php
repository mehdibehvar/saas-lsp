{{--TODO: replace user avatar with demo--}}
<a href="{{ safe_route('okb.topic.screen', $topic->id) }}" class="list-row">
    <div class="content">
        {{--<div class="status bg-danger-70"></div>--}}
        <div class="scrollable">
            <div class="info">
                <span class="title fa-number">{{ $topic->replies->count() }}</span>
                <span class="subtitle">پاسخ</span>
            </div>
            <div class="list-col full">
                <span class="title md">{{ $topic->title }}</span>
                <small class="subtitle">
                    <img class="avatar sm d-none d-sm-inline" title="{{ $topic->creator->display_name }}"
                         src="{{ $topic->creator->avatar_image['url'] ?? '' }}">
                    {{ $topic->creator->display_name }}
                </small>
            </div>
        </div>
        <div class="subtitle d-none d-lg-flex">
            <div class="avatar-stack d-flex align-items-center">
                <span class="px-0 pt-1 d-inline-block mx-2 fa-number">{{ $topic->likes }}</span>
                <i class="icon si-heart text-danger p-0 fs-20"></i>
            </div>
        </div>
        <div class="list-col ltr md-fit">
            <span class="w-md-100 w-fit badge" style="background-color: {{ $topic->customType->payload['color'] ?? '#e7f1fd' }}">
                <i class="{{ $topic->customType->payload['icon'] ?? 'si-user' }} py-2 py-md-0"></i>
                <span class="d-none d-md-inline">{{ $topic->customType->name_fa }}</span>
            </span>
        </div>
    </div>
</a>
