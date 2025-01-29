<div class="tab-content padding active">
    <form class="ajax-form" method="post" action="{{ safe_route('core.eventNotifyConfig.bulkStore') }}"
          data-jsc="ajax-form" data-after-success="refresh">
        @csrf
        <input type="hidden" name="module" value="{{ $module }}">

        @foreach ($settings->getData() as $eventNotifyConfigName => $data)
            <input type="hidden" name="event_notification_names[]" value="{{ $eventNotifyConfigName }}">
            @relativeInclude('module-notification-setting-item')
        @endforeach

        <div class="col-12">
            <button type="submit" class="btn-primary px-5">ذخیره</button>
        </div>

    </form>
</div>
