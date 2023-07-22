<form class="content row" enctype="multipart/form-data" method="post"
      data-after-success="refresh" data-jsc="ajax-form"
      action="{{ isset($quickbarLink) ? route('platform.quickbar.update', $quickbarLink->id) : route('platform.quickbar.store') }}">
    @csrf
    <input type="hidden" name="backurl" value="{{ route('platform.quickbar.list') }}">

    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>یک آیتم را انتخاب کنید</label>

            <select name="menu_item" class="select2">
                @foreach(routes() as $key => $items)
                    <optgroup label="{{ modules($key) ? modules($key)->name_fa : '' }}">
                        @foreach($items as $id => $item)
                            @if(!isset($item['url']))
                                @continue
                            @endif
                            @isset($item['sub_module'])
                                @if(! modules($item['sub_module'])?->is_active)
                                    @continue
                                @endif
                            @endisset
                            @if(isset($item['min_access']) && ! has_min_access($item['min_access'], $item['sub_module'] ?? $key))
                                @continue
                            @endif
                            <option
                                {{ isset($quickbarLink) && $item['icon'] == $quickbarLink->icon_class ? 'selected' : '' }}
                                value="{{ $item['icon'].'_'.$item['title'].'_'.$item['url'] }}">{{ $item['title'] }}</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>نحوه باز شدن لینک</label>
            <select class="select2" name="is_external">
                <option value="0">در صفحه کنونی</option>
                <option value="1">در صفحه جدید</option>
            </select>
        </div>
    </div>

    <div class="col-12">
        <div class="row d-flex align-items-center">
            <div class="col-sm-8">
                <label>
                    <input class="switch" type="checkbox" name="is_global" {{ isset($quickbarLink) && $quickbarLink->is_global ? 'checked' : '' }}>
                    برای همه
                </label>
            </div>
            <div class="col-4 d-flex">
                <button type="submit" class="btn-primary px-5 me-auto">ذخیره
                    <i class="si-arrow-left-r"></i>
                </button>
            </div>
        </div>
    </div>
</form>

