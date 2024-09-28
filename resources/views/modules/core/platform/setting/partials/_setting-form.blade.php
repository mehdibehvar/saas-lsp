<form class="ajax-form" method="post" action="{{ safe_route('core.setting.storeModuleSettings', $module) }}"
      data-jsc="ajax-form" data-after-success="refresh">
    @csrf
    <input type="hidden" name="module" value="{{ $module }}">
    <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

    @foreach($tabSettings['settings'] as $setting)
        <div class="row mb-4 align-items-center">
            <div class="col-sm-4">
                <label class="fs-17 fw-700 d-block">{{ $setting['title'] }}</label>
                @if(!empty($setting['description']) && isset($setting['description']->full))
                    <div class="{{ strlen($setting['description']->full) == strlen(utf8_decode($setting['description']->full)) ? 'ltr' : '' }}">
                        <p class="fs-14 text-secondary-85">{!! $setting['description']->full !!}</p>
                    </div>
                @endif
            </div>
            <div class="col-sm-8">
                {!! $setting['input'] !!}
            </div>
        </div>
    @endforeach

    <div class="row my-3 align-items-center">
        <div class="col-12">
            <button type="submit" class="btn-primary px-5">ذخیره و ارسال</button>
        </div>
    </div>
</form>
