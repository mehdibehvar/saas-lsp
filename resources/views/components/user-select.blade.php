<div class="input-group">
    <label>کاربران</label>
    <select name="{{ $name ?? 'user_id' }}[]" {{ !empty($id) ? "id={$id}" : '' }}
            data-placeholder="انتخاب کاربر" {{ isset($disable) && $disable ? 'disabled' : '' }}
            multiple class="select2-template {{ $classes ?? '' }}" data-template="users"
            data-ajax_url="{{ safe_route('core.user.getForSelect') }}">
        @isset($defaults)
            @foreach($defaults as $key => $value)
                <option selected value="{{ $key }}">{{ $value }}</option>
            @endforeach
        @endisset
    </select>
</div>
