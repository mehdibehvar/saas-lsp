<div class="list-row">
    <div class="content">
        <div class="list-col md flex-row align-items-center">
            <span>{{ $bookmark->entity->name_fa }}</span>
            <a class="text-primary si-external-link-r me-auto fs-20 fw-700" target="_blank"
               href="{{ safe_route('hlms.show', ['course' => $course->slug, 'lesson' => $bookmark->entity->id]) }}"></a>
        </div>

        <div class="list-col md">
            <span>{{ $bookmark->entity->module->name_fa }}</span>
        </div>

        <div class="scrollable">
            <div class="list-col full">{{ $bookmark->note }}</div>
        </div>

        <div class="d-flex align-items-center">
            <span data-jsc="footer.edit-form" data-tooltip="ویرایش" class="row-icon btn-circle sm si-edit-3"></span>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ safe_route('core.bookmark.unmark', $bookmark->id) }}","header":"حذف بوکمارک","message":"آیا قصد دارید این بوکمارک را حذف کنید؟","btn":"حذف"}'></span>
        </div>
    </div>
    <div class="footer edit-form" style="display: none;">
        <div class="mt-3">
            <h4 class="mb-3">ویرایش یادداشت</h4>
            <form method="POST" action="{{ safe_route('core.bookmark.update', $bookmark->id) }}"
                  data-jsc="ajax-form" data-after-success="refresh">
                @csrf
                <div class="mb-3">
                    <textarea rows="2" id="note" name="note">{!! $bookmark->note !!}</textarea>
                </div>
                <button class="btn-primary sm">ذخیره</button>
            </form>
        </div>
    </div>
</div>
