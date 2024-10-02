<select name="{{ $name }}{{ $multiple ? '[]' : '' }}" class="select2 {{ $isLtr ? 'ltr' : 'rtl' }}" {{ $multiple ? 'multiple' : '' }}>
    <option disabled>انتخاب کنید ...</option>
    @foreach($options as $value => $label)
        <option value="{{ $value }}" {{ in_array($value, json_decode($selectedValues, true)) ? 'selected' : '' }}>
            {{ $label }}
        </option>
    @endforeach
</select>
