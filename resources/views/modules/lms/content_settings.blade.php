<div class="tab-content padding active">
    <form class="ajax-form" method="post" action="{{ safe_route('core.eventNotification.updateEventNotification') }}"
          data-jsc="ajax-form" data-after-success="refresh">
        @csrf
        <input type="hidden" name="module" value="{{ $module }}">

        @relativeInclude('setting-partials._new-user')
        @relativeInclude('setting-partials._result-exam')
        @relativeInclude('setting-partials._cource-complete')


        <div class="col-12">
            <button type="submit" class="btn-primary px-5">ذخیره</button>
        </div>

    </form>
</div>
