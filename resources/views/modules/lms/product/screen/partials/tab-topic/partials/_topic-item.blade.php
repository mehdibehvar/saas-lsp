<a href="{{ route('support.topic.screen', $topic->id) }}" class="list-row">
    <div class="content">
        <div class="scrollable">

            <div class="info {{ $topic['resolved_by'] != null ? 'resolved' : '' }}">
                <span class="title">{{ to_persian($topic['reply_count']) }}</span>
                <span class="subtitle">پاسخ</span>
            </div>

            <div class="list-col full">
                <span class="title md">{{ $topic->title }}</span>
                <small class="subtitle">
                    <img class="avatar sm d-none d-sm-inline" title="{{ $topic['creator']['display_name'] != null ? $topic['creator']['display_name'] : $topic['creator']['real_name'] }}"
                         src="{{ $topic['creator']['avatar_url'] }}">
                    {{ $topic['creator']['display_name'] != null ? $topic['creator']['display_name'] : $topic['creator']['real_name'] }}
                </small>


            </div>
        </div>
        @if($topic['resolved_by'] != null)
            <span class="subtitle d-none d-lg-flex" title="{{ $topic['resolver']['display_name'] != null ? 'حل شده توسط '.$topic['resolver']['display_name'] : 'حل شده توسط '.$topic['resolver']['real_name'] }}">
            {{ $topic['resolver']['display_name'] != null ? 'حل شده توسط '.$topic['resolver']['display_name'] : 'حل شده توسط '.$topic['resolver']['real_name'] }}<img class="avatar sm left"
                                    src="{{ $topic['resolver']['avatar_url'] }}" title="{{ $topic['resolver']['display_name'] != null ? $topic['resolver']['display_name'] : $topic['resolver']['real_name'] }}">
        </span>
        @elseif($topic['last_replier'] != null)
            <span class="subtitle d-none d-lg-flex" title="{{ !is_null($topic['last_replier']?->display_name) ? 'آخرین پاسخ توسط '.$topic['last_replier']?->display_name : 'آخرین پاسخ توسط '.($topic['last_replier']->real_name ?? '') }}">
            {{ !is_null($topic['last_replier']?->display_name ?? null) ? 'آخرین پاسخ توسط '.$topic['resolver']?->display_name : 'آخرین پاسخ توسط '.$topic['last_replier']?->real_name }}
                <img class="avatar sm left" src="{{ $topic['last_replier']->avatar_url }}" title="{{ $topic['last_replier']?->display_name != null ? $topic['last_replier']->display_name : $topic['last_replier']->real_name }}">
        </span>


        @endif
    </div>
</a>
