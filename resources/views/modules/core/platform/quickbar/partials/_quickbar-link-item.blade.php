<li class="dd-item" data-id="{{ $quickbarLink->id }}">
    <div class="list-row sm grid">
        <div class="content">
            <div class="scrollable dd-handle">
                <div class="list-col lg d-flex">
                    <div class="title fw-700">
                            <span class="ms-2 fs-22 {{ $quickbarLink->icon->class }}"></span>
                        <span>
                            <div class="md">{{ $quickbarLink->title }}</div>
                        </span>
                    </div>
                </div>
            </div>
            <div class="list-col lg">
                <a href="{{ $quickbarLink->url }}" target="_blank" class="ltr fs-14 text-secondary-50">{{ $quickbarLink->url }}</a>
            </div>
            <div class="d-flex align-items-center">
                <label class="btn btn-rounded  sm ms-2">
                    <input type="checkbox" name="current_light" {{ $quickbarLink->is_active ? 'checked' : '' }}
                    data-ajax='{"route":"{{ route('platform.quickbar.toggleStatus', $quickbarLink->id) }}","_token":"{{ csrf_token() }}"}'
                           data-jsc="ajax-request-onChange" data-after-success="refresh"><span>فعال</span>
                </label>
                <span class="row-icon btn-circle sm si-edit-3" data-jsc="footer.edit-form"></span>
                <a href="" class="row-icon ha-show btn-circle sm si-trash" data-jsc="modal#action-modal"
                   data-modal='{"action":"{{ route('platform.quickbar.delete', $quickbarLink->id) }}","header":"حذف لینک","message":"آیا قصد دارید این لینک را حذف کنید؟","btn":"حذف"}'></a>
                <span class="row-icon btn-circle si-arrows-move-2-r sm fw-700"></span>
            </div>
        </div>
        <div class="footer edit-form" style="display: none;">
            <div class="mt-3">
                @relativeInclude('_quickbar-link-form', ['quickbarLink' => $quickbarLink])
            </div>
        </div>
    </div>
</li>
