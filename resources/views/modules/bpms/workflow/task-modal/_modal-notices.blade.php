<div class="tab-content notices {{ isset($currentTab) && $currentTab == 'notices' ? 'active' : '' }}">
    <div class="card h-100 gap-0 pb-0">
        <div class="header py-3">
            <i class="icon si-comment-text-r"></i>
            <span class="title">ارسال پیام</span>
            <button onclick="toggleClass(this, '.message-form', 'd-none')"
                    class="btn-primary sm me-auto">ارسال پیام
            </button>
        </div>

        <div class="list-row-simple bg-white m-0">
            <div class="row">
                @relativeInclude('_modal-notice-form')
                @if($notices->count() > 0)
                    @foreach($notices as $notice)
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
                                        <p class="subtitle">{{ $notice->payload['content_mail'] ?? ($notice->payload['content_app'] ?? ($notice->payload['content_sms'] ?? $notice->payload['content_telegram'])) }}</p>
                                    </div>
                                    <div class="list-col">{{ verta($notice->created_at)->format('%d %B Y') }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p>موردی یافت نشد!</p>
                @endif
            </div>
        </div>

    </div>
</div>
