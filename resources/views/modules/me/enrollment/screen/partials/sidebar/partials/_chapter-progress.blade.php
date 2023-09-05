<div class="padding-x mb-4 mt-0 py-2">
    <div class="progress bg-secondary-7">
        <span style="width: {{ $userChapterLog?->progress_percent ?? 0 }}%" class="bg-success"></span>
    </div>
    <small class="t-subtitle text-success pt-3 float-start">{{ to_persian($chapterItemsLogCount) }} از {{ to_persian($chapterItems->count()) }} جلسه را مشاهده کرده‌اید</small>
</div>
