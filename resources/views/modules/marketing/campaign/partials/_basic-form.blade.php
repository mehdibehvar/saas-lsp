<div class="tab-content {{ !$tab || $tab == 'info' ? 'active' : '' }}">
    <form enctype="multipart/form-data" method="post" data-after-success="refresh"
          action="{{ isset($campaign) ? safe_route('marketing.campaign.update', $campaign->id) : safe_route('marketing.campaign.store') }}"
          data-jsc="ajax-form" class="padding-x row">
        @csrf
        @isset($campaign)
            @method('PUT')
        @endisset

        <div class="col-lg-6 col-12">
            <div class="input-group">
                <label>عنوان کمپین</label>
                <input type="text" name="title" value="{{ $campaign->title ?? '' }}">
            </div>
        </div>
        <div class="col-lg-6 col-12 ltr">
            <div class="input-group">
                <label style="min-width: auto">SLUG</label>
                <input type="text" class="slugify" name="slug" value="{{ $campaign->slug ?? '' }}">
            </div>
        </div>
        <div class="col-12 ltr">
            <div class="input-group">
                <label style="min-width: auto">Landing url</label>
                <input type="text" name="landing_url" value="{{ $campaign->landing_url ?? '' }}">
            </div>
        </div>
        <div class="col-lg-6 col-12">
            <div class="input-group">
                <label>شروع کمپین</label>
                <input type="text" class="datepicker" name="starts_at"
                       value="{{ isset($campaign) ? $campaign->starts_at?->format('Y-m-d') : '' }}">
            </div>
        </div>
        <div class="col-lg-6 col-12">
            <div class="input-group">
                <label>پایان کمپین</label>
                <input type="text" class="datepicker" name="ends_at"
                       value="{{ isset($campaign) ? $campaign->ends_at?->format('Y-m-d') : '' }}">
            </div>
        </div>

        <div class="col-12">
            <textarea name="description" placeholder="توضیحات" rows="3">{{ $campaign->description ?? '' }}</textarea>
        </div>

        <div class="col-12 mb-4">
            <div class="row align-items-center">
                <div class="col-sm-2">
                    <label>
                        <input class="switch" type="checkbox"
                               name="is_active" {{ isset($campaign) && $campaign->is_active ? 'checked' : '' }}>
                        <span>کمپین فعال شود</span>
                    </label>
                </div>
                <div class="col-sm-6">
                    <label>
                        <input class="switch" type="checkbox"
                               name="hide_banner" {{ isset($campaign) && !$campaign->banner_display_state ? 'checked' : '' }}>
                        <span>عدم نمایش بنر در سایت</span>
                    </label>
                </div>
                <div class="col-sm-4 d-flex">
                    <button type="submit" class="btn-primary px-4 me-auto">ذخیره کمپین
                        <i class="si-arrow-left-r"></i>
                    </button>
                </div>
            </div>
        </div>

    </form>
</div>
