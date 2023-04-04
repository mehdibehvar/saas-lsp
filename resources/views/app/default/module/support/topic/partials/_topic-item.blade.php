{{--TODO: replace user avatar with demo--}}
<a href="{{ route('support.topic.screen', $topic->id) }}" class="list-row">
    <div class="content">
        {{--<div class="status bg-danger-70"></div>--}}
        <div class="scrollable">
            <div class="info">
                <span class="title">{{ $topic->replies->count() }}</span>
                <span class="subtitle">پاسخ</span>
            </div>
            <div class="list-col full">
                <span class="title md">{{ $topic->title }}</span>
                <small class="subtitle">
                    <img class="avatar sm d-none d-sm-inline" title="{{ $topic->creator->display_name }}"
                         src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}">
                    {{ $topic->creator->display_name }}
                </small>
            </div>
        </div>
        @if($topic->community)
            <div class="list-col sm subtitle">
                <span class="badge-success sm px-3">{{ $topic->community->slug ?? null }}</span>
            </div>
        @endif
        @if($topic->replies->count() > 0)
            @php($lastReply = $topic->replies->first())
            <span class="subtitle d-none d-lg-flex" title="{{ $lastReply->replier->display_name }}">
            {{ verta($lastReply->created_at)->format('%d %B %Y') }}
            <img class="avatar sm left" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}">
        </span>
        @else
            <span class="subtitle d-none d-lg-flex">بدون پاسخ</span>
        @endif
        <div class="list-col ltr md-fit">
            <span class="{{ $topic->status->toClass() }} w-md-100 w-fit">
                <i class="{{ $topic->status->toIcon() }} py-2 py-md-0"></i>
                <span class="d-none d-md-inline">{{ $topic->status->toPersian() }}</span>
            </span>
        </div>
    </div>
</a>
