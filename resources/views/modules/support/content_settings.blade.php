<div class="tab-content padding active">
    <form class="ajax-form" method="post" action="{{ safe_route('core.setting.storeModuleSettings', $module) }}"
          data-jsc="ajax-form" data-after-success="refresh">
        @csrf
        <input type="hidden" name="module" value="{{ $module }}">

        @relativeInclude('setting-partials._new-topic')
        @relativeInclude('setting-partials._new-reply-by-owner')
        @relativeInclude('setting-partials._new-reply-by-other')
        @relativeInclude('setting-partials._reminder')

        <div class="col-12">
            <button type="submit" class="btn-primary px-5">ذخیره</button>
        </div>

    </form>
</div>
