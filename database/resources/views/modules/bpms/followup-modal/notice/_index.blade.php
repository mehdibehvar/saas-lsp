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
                @relativeInclude('_notice-form')
                @if(count($followupManager->taskNotices) > 0)
                    @foreach($followupManager->taskNotices as $notice)
                        @relativeInclude('_notice-item')
                    @endforeach
                @else
                    <p>موردی یافت نشد!</p>
                @endif
            </div>
        </div>

    </div>
</div>
