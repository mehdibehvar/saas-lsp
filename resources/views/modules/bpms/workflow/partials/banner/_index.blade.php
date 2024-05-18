<div class="tab-content {{ isset($tab) && $tab == 'banner' ? 'active' : '' }}">
    <div class="padding-x">
        @isset($workflow)
            <form action="{{ safe_route('bpms.workflow.uploadBanner', ['workflow' => $workflow->id]) }}"
                method="post" data-jsc="ajax-form" data-after-success="refresh">
                @csrf
                <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
                <div class="row">
                    <div class="col-lg-6 col-md-8 col-12">
                        <div id="app">
                            <v-uploader
                             uploader-text="آپلود تصویر"
                             :simple-uploader="true"
                             :has-preview="true"
                             entity-type="bpms_workflows"
                             collection-name="banner"
                                entity-id="{{ $workflow->id }}">
                            </v-uploader>
                        </div>
                        <img class="mt-4 w-auto" style="max-height:250px;" src="{{ $workflow->banner }}" alt="{{ $workflow->name_fa }}" />
                    </div>
{{--                    <div class="col-12 ">--}}
{{--                        <button class="px-5 btn-success me-auto" type="submit">ذخیره</button>--}}
{{--                    </div>--}}
                </div>
            </form>
        @else
            <div class="alert bg-warning">در ابتدا باید اطلاعات فرایند را وارد کنید.</div>
        @endisset
    </div>
</div>

