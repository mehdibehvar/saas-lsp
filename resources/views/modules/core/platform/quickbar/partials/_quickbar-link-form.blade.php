<form class="content row" enctype="multipart/form-data" method="post"
      data-after-success="refresh" data-jsc="ajax-form"
      action="{{ isset($quickbarLink) ? safe_route('platform.quickbar.update', $quickbarLink->id) : safe_route('platform.quickbar.store') }}">
    @csrf
    <input type="hidden" name="backurl" value="{{ safe_route('platform.quickbar.list') }}">
    <input type="hidden" name="type" value="menu">

    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>یک آیتم را انتخاب کنید</label>
            <select
             name="menu_item" 
             class="select2-template"
             data-template="with-icon"
            data-ajax-url="{{ safe_route('platform.quickbar.menuForSelect') }}">
                @isset($quickbarLink)
                    <option value="{{ $quickbarLink->icon_class }}_{{ $quickbarLink->title }}_{{ $quickbarLink->url }}">{{ $quickbarLink->icon_class }}_{{ $quickbarLink->title }}</option>
                @endisset
            </select>
        </div>
    </div>

    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>نحوه باز شدن لینک</label>
            <select class="select2" name="is_external">
                <option value="0" {{ !isset($quickbarLink) || !$quickbarLink->is_external ? 'selected' : '' }}>در صفحه کنونی</option>
                <option value="1" {{ isset($quickbarLink) && $quickbarLink->is_external ? 'selected' : '' }}>در صفحه جدید</option>
            </select>
        </div>
    </div>

    <div class="col-12">
        <div class="row d-flex align-items-center">
            <div class="col-sm-8">
                <label>
                    <input class="switch" type="checkbox"
                           name="is_global" {{ isset($quickbarLink) && $quickbarLink->is_global ? 'checked' : '' }}>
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

