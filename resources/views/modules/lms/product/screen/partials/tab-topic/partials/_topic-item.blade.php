<a href="{{ safe_route('support.topic.screen', $topic->id) }}" class="list-row">
    <div class="content">
        <div class="scrollable">

            <div class="info {{ $topic['resolved_by'] != null ? 'resolved' : '' }}">
                <span class="title">{{ to_persian($topic['reply_count']) }}</span>
                <span class="subtitle">پاسخ</span>
            </div>

            <div class="list-col full">
                <span class="title md">{{ $topic->title }}</span>
                <small class="subtitle">
                    <img class="avatar sm d-none d-sm-inline" title="{{ $topic['creator']['full_name'] }}"
                         src="{{ $topic['creator']['avatar_image_url'] }}">
                    {{ $topic['creator']['full_name'] }}
                </small>


            </div>
        </div>
        @if($topic['resolved_by'] != null)
            <span class="subtitle d-none d-lg-flex" title="حل شده توسط {{ $topic['resolver']['full_name'] }}">
            حل شده توسط {{ $topic['resolver']['full_name'] }}<img class="avatar sm left"
                                    src="{{ $topic['resolver']['avatar_image_url'] }}" title="{{ $topic['resolver']['full_name'] }}">
        </span>
        @elseif($topic['lastReplier'] != null)
            <span class="subtitle d-none d-lg-flex" title="آخرین پاسخ توسط {{ $topic['lastReplier']?->full_name }}">
            آخرین پاسخ توسط {{ $topic['lastReplier']?->full_name }}
                <img class="avatar sm left" src="{{ $topic['lastReplier']->avatar_image['url'] ?? '' }}" title="{{ $topic['lastReplier']?->full_name }}">
        </span>


        @endif
    </div>
</a>
