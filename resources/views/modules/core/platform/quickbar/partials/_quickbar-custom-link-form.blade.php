<form class="content row" enctype="multipart/form-data" method="post"
      data-after-success="refresh" data-jsc="ajax-form"
      action="{{ isset($quickbarLink) ? safe_route('platform.quickbar.update', $quickbarLink->id) : safe_route('platform.quickbar.store') }}">
    @csrf
    <input type="hidden" name="backurl" value="{{ safe_route('platform.quickbar.list') }}">
    <input type="hidden" name="type" value="custom">

    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label style="min-width: auto">ایکون</label>
            <select name="icon_class"
             class="select2-template"
             data-template="with-icon"
             data-ajax-url="{{ safe_route('platform.icon.getForSelect') }}"
             
             >
                @isset($quickbarLink)
                    <option value="{{ $quickbarLink->icon_class }}">{{ $quickbarLink->icon_class }}</option>
                @endisset
            </select>
        </div>
    </div>

    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label style="min-width: auto">عنوان</label>
            <input type="text" name="title" value="{{ $quickbarLink->title ?? '' }}">
        </div>
    </div>

    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>نحوه باز شدن لینک</label>
            <select class="select2" name="is_external">
                <option {{ !isset($quickbarLink) || !$quickbarLink->is_external ? 'selected' : ''  }} value="0">در صفحه کنونی</option>
                <option {{ isset($quickbarLink) && $quickbarLink->is_external ? 'selected' : ''  }} value="1">در صفحه جدید</option>
            </select>
        </div>
    </div>

    <div class="col-12">
        <div class="input-group">
            <input type="text" class="ltr" name="url" value="{{ $quickbarLink->url ?? '' }}">
            <label class="ltr">Link url</label>
        </div>
    </div>

    <div class="col-12">
        <div class="row d-flex align-items-center">
            <div class="col-sm-8">
                <label>
                    <input class="switch" type="checkbox" {{ isset($quickbarLink) && $quickbarLink->is_global ? 'checked' : '' }} name="is_global">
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
