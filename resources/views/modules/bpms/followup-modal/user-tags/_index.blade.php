@php
    $route = safe_route(
        'bpms.workflow.task.user-tags.list',
        [
             'selectedIds' => implode(',', $userTags?->pluck('id')->toArray() ?? []),
             'mobile' => $task->mobile,
        ]
    );
@endphp
<div class="d-flex align-items-center w-100 gap-1 flex-wrap user-tags-container">
    <div class="tags">
        @if($userTags)
            @foreach($userTags as $tag)
                <div class="board-badge bg-secondary-7 text-secondary-85">{{ $tag->name_fa }}</div>
            @endforeach
        @endif
    </div>
    <div class="sticky-action right stable">
        <i
            class="action-btn bg-secondary-7 cursor-pointer border-radius-50 fs-15 fw-600 si-plus-r text-secondary-85"
            data-tooltip="افزودن برچسب" data-jsc="ajax-request" data-after-success="closure" data-fn="afterLoadUserTags"
            data-target=".user-tags-container .action-content" data-method="get" data-stable="true"
            data-before-send="userTagsLoading"
            data-ajax='{"route": "{{ $route }}"}'
        ></i>
        <div class="action-content card sm p-4"></div>
    </div>
</div>
<style>
    .tag-loading-indicator {
        left: 18px
    }

    .user-tags-container .sticky-action {
        position: relative;
        left: unset;
        right: unset;
        top: unset;
        bottom: unset;
    }

    .user-tags-container .action-content {
        left: auto;
        right: 75%;
        top: 92%;
    }

    .user-tags-container .board-badge {
        padding-top:2px;
        cursor:default
    }

    .user-tags-container i {
        vertical-align:middle;
        padding:4px
    }

    .user-tags-container label:hover,
    .user-tags-container label.checked {
        background-color: #f3f3f3;
    }

    .action-content .spinner:before {
        border-color: var(--primary-85);
        border-top-color: var(--spinner-color);
        border-left-color: var(--spinner-color);
        border-bottom-color: var(--spinner-color);
    }
</style>
