<div class="input-group">
    <label>کاربران</label>
    <select name="{{ $name ?? 'user_id' }}[]" id="{{ $id ?? 'users_list' }}"
            data-placeholder="انتخاب کاربر" {{ isset($disable) && $disable ? 'disabled' : '' }}
            multiple class="select2-template {{ $classes ?? '' }}" data-template="users"
            data-ajax_url="{{ route('core.user.getForSelect') }}">
    </select>
</div>
