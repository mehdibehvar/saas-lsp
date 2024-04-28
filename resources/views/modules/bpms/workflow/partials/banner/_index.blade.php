<div class="tab-content {{ isset($tab) && $tab == 'banner' ? 'active' : '' }}">
    <div class="padding-x">
        @isset($workflow)
            <form action="{{ safe_route('bpms.workflow.uploadBanner', ['workflow' => $workflow->id]) }}"
                method="post" data-jsc="ajax-form" data-after-success="refresh">
                @csrf
                <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
                <div class="row">
                    <div class="col-lg-6 col-md-8 col-12">
                        <div class="input-group">
                            <label style="min-width: auto">تصویر</label>
                            <label class="btn primary full position-relative" for="file-image">
                                <span>آپلود</span>
                                <span class="d-none d-sm-inline-flex"> تصویر</span>
                                <input type="file" name="banner" id="file-image" class="d-none">
                            </label>
                        </div>
                        <img class="mt-4 w-auto" style="max-height:250px;" src="{{ storage_url($workflow->banner_url) }}" alt="{{ $workflow->name_fa }}" />
                    </div>
                    <div class="col-12 ">
                        <button class="px-5 btn-success me-auto" type="submit">ذخیره</button>
                    </div>
                </div>
            </form>
        @else
            <div class="alert bg-warning">در ابتدا باید اطلاعات فرایند را وارد کنید.</div>
        @endisset
    </div>
</div>

