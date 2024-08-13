<tr>
    <td class="">
        <input class="top-pos-4 position-relative tr-checkbox" type="checkbox" name="tasks" value="{{ $task->id }}">
    </td>
    <td>
        <img src="{{ $task->user_avatar }}" alt="{{ $task->username }}" class="avatar">
        <span class="mark">{{ $task->username }}</span>
    </td>
    <td><small class="d-inline t-subtitle mark">{{ $task->mobile }}</small></td>
    <td class="sort" data-sort-target="{{ $task->entity_title }}">
        <img src="{{ $task->entity_thumbnail }}" alt="{{ $task->entity_title }}"
             class="avatar border-radius-0">
        <small class="d-inline t-subtitle mark">{{ $task->entity_title }}</small>
    </td>
    <td class="text-center">
        <span class="t-subtitle">{{ $task->entity_price }}</span>
    </td>
    <td class="text-center">
        <span class="mark">{{ $task->source }}</span>
    </td>
    <td class="text-center">
        <button class="btn-circle xs si-trash transparent" data-jsc="modal#action-modal"
                data-modal='{"action":"{{ route('bpms.workflow.task.delete', $task->id) }}","method":"delete","header":"حذف تسک","message":"آیا قصد دارید این تسک را حذف کنید؟","btn":"حذف"}'></button>
    </td>
</tr>
