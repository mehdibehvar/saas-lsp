<div class="active row">
    <div class="col-12">
        <div class="list-row-simple m-0">
            <div class="row">
                <div class="col-12">
                    <label class="lg">
                        متن، عنوان و نحوه ارسال اطلاعیه را مشخص کنید
                    </label>
                </div>
                <div class="col-lg-8">
                    <div class="input-group">
                        <label>عنوان</label>
                        <input type="text" name="title" value="{{ $notification->title ?? '' }}" placeholder="عنوان رو بنویسید..." required>
                    </div>
                </div>
                <x-notification-content-form :customVariableKeys="$customVariableKeys ?? null" :uniqueId="$uniqueId"
                                             :notification="$notificationContent ?? null">
                </x-notification-content-form>
            </div>
        </div>
    </div>
    <div class="col-12">
        <div class="list-row-simple m-0">
            <div class="row">
                <div class="col-12">
                    <label class="lg">متغیرهای قابل استفاده در متن:</label>
                </div>
                <div class="col-12">
                    @foreach(array_keys($notificationVariables) as $varName)
                        <div data-jsc="copy" data-value="{{ $varName }}"
                             class="badge-primary mb-1 rounded sm ltr hoverable cursor-pointer copy-toast">
                            {{ $varName }}
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="col-12">
        <div class="list-row-simple m-0">
            <label for="">
                <input type="checkbox" name="with_duplicate_users" class="switch" checked>
                حذف گیرندگان تکراری
            </label>
        </div>
    </div>
</div>
