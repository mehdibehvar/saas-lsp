<form enctype="multipart/form-data" method="post" data-after-success="refresh" class="content"
      data-jsc="ajax-form" action="{{ route('core.notification-instant.store') }}">
    @csrf
    <input type="hidden" name="backurl" value="{{ route('core.notificationMessage.list') }}">
    <div class="row padding-x pt-lg-5 justify-content-center">
        <div class="col-xl-11 col-lg-8">
            <div class="row mt-2 mb-3 align-items-center">
                <div class="col-12 d-flex justify-items-center align-items-center gap-2">
                    <input class="form-check-input select-type" checked type="radio" name="type" value="positions">
                    <div class="input-group">
                        <label>موقعیت شغلی</label>
                        <select name="position_ids[]" class="select2-standard" multiple
                                data-ajax_url="{{ route('hr.position.getForSelect', ['key' => 'id']) }}"
                                data-placeholder="انتخاب موقعیت شغلی">
                        </select>
                    </div>
                </div>
                <div class="col-12 d-flex justify-items-center align-items-center gap-2">
                    <input class="form-check-input select-type" type="radio" name="type" value="users">
                    @include('Component::user-select', ['disable' => true, 'name' => 'user_ids'])
                </div>
                <div class="col-12 d-flex justify-items-center align-items-center gap-2">
                    <input class="form-check-input select-type" type="radio" name="type" value="entities">
                    @relativeInclude('_notification-products-select')
                </div>
                <div class="col-12 mt-4">
                    <div class="input-group">
                        <label>عنوان</label>
                        <input type="text" name="title" value="{{ $notificationMessage->title ?? null }}">
                    </div>
                </div>
                @relativeInclude('_notification-global-section-form')
                <div class="footer">
                    <span class="ms-auto t-subtitle">متغیرهای قابل استفاده در متن:</span>
                    @foreach(array_keys(config('notification.variables')) as $varName)
                        <div data-jsc="copy" data-value="{{ $varName }}"
                             class="badge-primary-light rounded sm ltr hoverable cursor-pointer copy-toast">
                            {{ $varName }}
                        </div>
                    @endforeach
                </div>
                <div class="col-lg-2 col-sm-4 col-12">
                    <button type="submit" class="btn-primary px-4 w-100">ذخیره</button>
                </div>
            </div>
        </div>
    </div>
</form>

@push('footer')
    <script src="{{ Vite::asset('resources/assets/js/pages/notification-instant-form.js') }}" type="module"></script>
@endpush
