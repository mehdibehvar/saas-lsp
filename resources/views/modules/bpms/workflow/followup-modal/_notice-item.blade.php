<div class="list-row icon-sm">
    <div class="content">
        <div class="scrollable">
            <div class="list-col md">
                <div class="title">
                    <img
                        src="{{ $notice->task->user ? $notice->task->user->avatar : ($notice->task->email ? \Creativeorange\Gravatar\Facades\Gravatar::get($notice->task->email) : asset('img/gravatar.jpeg')) }}"
                        alt="{{ $notice->task->full_name }}" class="avatar">
                    <span class="subtitle">توسط: {{ $notice->task->full_name }}</span>
                </div>
            </div>
            <div class="separator {{ $notice->channel?->toIcon() ?? 'si-comment-text-r' }}"></div>
            <div class="list-col lg">
                <p class="subtitle">{{ $notice->payload['content'] }}</p>
            </div>
            <div class="list-col">{{ verta($notice->created_at)->format('%d %B Y') }}</div>
        </div>
    </div>
</div>
