<section>
    <div class="header position-relative">
        <span class="title">upload gallery</span>
    </div>
    <div class="content padding-x">
        <div class="row">
            <div class="col-12">
                <div class="content padding-x">
                    <form method="post" action="" data-jsc="ajax-form" data-after-success="replace"
                        data-target="#post-media-section">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="backurl" value="">
                        <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
                        <div class="input-group mt-2">
                            <input type="text" name="title" placeholder="عنوان">
                            <label class="bg-white cursor-pointer">
                                نمایش در گالری
                                <input type="hidden" class="switch me-2" name="is_gallery_item" value="false">
                                <input type="checkbox" class="switch me-2" name="is_gallery_item" value="true">
                            </label>
                            <label class="btn sm position-relative">
                                <i class="si-file-upload"></i>
                                انتخاب فایل
                                <input type="file" name="media" class="d-none">
                            </label>
                            <button type="submit" class="text-primary">آپلود</button>
                        </div>
                    </form>
                    <div id="post-media-section">

                        <div class="mt-4 overflow-x-scroll">
                            <div class="list-row head">
                                <div class="content align-items-center">
                                    <div class="list-col flex-grow-1">
                                        <span class="title">مدیا</span>
                                    </div>
                                    <div class="list-col align-items-center sm">
                                        <span class="title">حجم</span>
                                    </div>
                                    <div class="list-col align-items-end">
                                        <span class="title">{{ $infoTitle ?? 'اطلاعات' }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="list-row type-text hover-action">
                                <div class="content">
                                    @if (0)
                                        <img class="lg"
                                            src="{{ config('attachment.defaults.' . $attachment->ext, config('attachment.defaults.default')) }}"
                                            alt="">
                                    @else
                                        <img class="lg" src="{{ Vite::image('/demo/article/1.png') }}"
                                            alt="">
                                    @endif
                                    <div class="list-col flex-grow-1">
                                        <span title="xasxas">ascsad</span>
                                        <div class="options ha-show">
                                            <a href="#" class="copy-text" data-value="dsfsfsf">
                                                <i class="si-copy-r"></i>
                                                کپی
                                            </a>
                                            <a href="">ویرایش</a>
                                            <a class="text-danger-dark" data-jsc="modal#action-modal" data-modal=''
                                                href="#">پاک کردن</a>
                                            <a href="" target="_blank">نمایش</a>
                                        </div>
                                    </div>
                                    <div class="list-col sm align-items-center">
                                        <span class="subtitle">
                                            @if (true)
                                                {{ ceil(5345 / 1000) }}KB
                                            @else
                                                {{ ceil(5645 / 1000000) }}MB
                                            @endif
                                            @if (true)
                                                , {{ 44 }}s
                                            @endif
                                        </span>
                                    </div>
                                    <div class="list-col align-items-end">
                                        <form action="" method="post" data-jsc="ajax-form-onChange">
                                            @csrf
                                            @method('PUT')
                                            <label class="title cursor-pointer">
                                                @if (true)
                                                    <input type="hidden" class="switch me-2" name="is_displayed"
                                                        value="false">
                                                    <input type="checkbox" class="switch me-2" name="is_displayed"
                                                        value="true"
                                                        @if (false) checked="checked" @endif>
                                                @elseif(false)
                                                    <input type="hidden" class="switch me-2" name="is_gallery_item"
                                                        value="false">
                                                    <input type="checkbox" class="switch me-2" name="is_gallery_item"
                                                        value="true"
                                                        @if (false) checked="checked" @endif>
                                                @else
                                                    ----
                                                @endif
                                            </label>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
