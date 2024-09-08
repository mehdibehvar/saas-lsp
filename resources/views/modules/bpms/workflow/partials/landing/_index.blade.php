<div class="tab-content {{ isset($tab) && $tab == 'landing' ? 'active' : '' }}">
    @php
        $unique_id = create_unique_id();
    @endphp
    <div class="padding-x pt-0 pt-md-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <form action="" method="post" data-jsc="ajax-form" data-after-success="refresh" class="row mb-5">
                    @csrf

                    <div class="col-12">
                        <div class="input-group">
                            <label>عنوان اصلی</label>
                            <input type="text" placeholder="تایپ کنید ...">
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="input-group">
                            <label>زیرعنوان</label>
                            <input type="text" placeholder="تایپ کنید ...">
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="line-separator first empty"></div>
                    </div>
                    @if (isset($workflow))
                        <div class="col-6">
                            <v-uploader :simple-uploader="true" thumb-class="full-width" uploader-text="ویدیو معرفی"
                                collection-name="video" entity-type="bpms_workflows"
                                entity-id="{{ $workflow->id }}">
                            </v-uploader>
                        </div>
                        <div class="col-6">
                            <v-uploader :simple-uploader="true" thumb-class="full-width" uploader-text="بنر لندینگ"
                                collection-name="banner" entity-type="bpms_workflows"
                                entity-id="{{ $workflow->id }}">
                            </v-uploader>
                        </div>
                    @else
                        <div class="col-6">
                            <v-uploader :simple-uploader="true" :unique-id="'{{ $unique_id }}'"
                                thumb-class="full-width" uploader-text="ویدیو معرفی" collection-name="video">
                            </v-uploader>
                        </div>
                        <div class="col-6">
                            <v-uploader :simple-uploader="true" :unique-id="'{{ $unique_id }}'"
                                thumb-class="full-width" uploader-text="بنر لندینگ" collection-name="banner">
                            </v-uploader>
                            <input type="hidden" name="unique_id" value="{{ $unique_id }}">
                        </div>
                    @endif
                    <div class="col-12">
                        <label class="mb-3 mt-4 fw-700"> توضیحات کوتاه </label>
                        <label class="d-flex text-secondary-60 mb-4 ckeditor-term-count-label-text">
                            <i class="icon si-alert-circle-r"></i>
                            <span class="title"
                                data-stable-text="این توضیح در کنار ویدیو/ بنر لندینگ در بالای صفحه نمایش داده میشود">این
                                توضیح در کنار ویدیو/ بنر لندینگ در بالای صفحه نمایش داده میشود (۵۰۰ کلمه)</span>
                        </label>
                        <textarea class="text-editor" name="short_description" data-class="ckeditor-term-count"
                            data-label=".ckeditor-term-count-label-text" data-term-max="500" data-term-type="words"
                            placeholder="توضیحات کوتاه را وارد کنید">{{ old('short_description') ?? '' }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="my-3 fw-700"> توضیحات کامل </label>
                        <textarea class="editor" name="description" placeholder="توضیحات کامل را وارد کنید">{{ old('note') ?? '' }}</textarea>
                    </div>
                    <div class="col-12 mb-4">
                        <div class="input-group ltr gap-0">
                            <button class="btn si-copy-r copy-toast" data-jsc="copy"
                                data-value="https://7learn.com/w/slug"></button>
                            <div class="p-0 w-0"></div>
                            <a href="#" target="_blank"
                                class="btn full justify-content-start">https://7learn.com/w/slug</a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <label>
                            <input type="checkbox" class="switch">
                            فعال سازی لندینگ
                        </label>
                    </div>
                    <div class="col-lg-6 d-flex">
                        <button class="px-5 btn-success me-auto" type="submit">ذخیره</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
