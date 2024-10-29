<div class="tab-content padding active">
    <form class="ajax-form" method="post" action="{{ safe_route('core.eventNotification.processNotifications') }}"
          data-jsc="ajax-form" data-after-success="refresh">
        @csrf
        <input type="hidden" name="module" value="{{ $module }}">

        @foreach ($settings->getNotificationKeys() as $configKey)
            @include('modules.lms.setting-partials._notification-settings', ['configKey' => $configKey])
        @endforeach

        <div class="col-12">
            <button type="submit" class="btn-primary px-5">ذخیره</button>
        </div>

    </form>
</div>
