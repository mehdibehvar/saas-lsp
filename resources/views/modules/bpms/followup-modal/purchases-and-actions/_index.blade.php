<div class="tab-content enrollments {{ isset($currentTab) && $currentTab == 'enrollments' ? 'active' : '' }}">
    <div class="card h-100">

        <div class="header py-3">
            <i class="icon si-credit-card-r"></i>
            <span class="title">خریدها و اقدامات کاربر</span>
        </div>

        <div class="p-0 gap-0">
            @if(count($followupManager->enrollments) > 0)
                @foreach($followupManager->enrollments as $enrollment)
                    @relativeInclude('_enrollment-item')
                @endforeach
            @else
                <p class="px-4">خریدی یافت نشد.</p>
            @endif
        </div>

    </div>
</div>
