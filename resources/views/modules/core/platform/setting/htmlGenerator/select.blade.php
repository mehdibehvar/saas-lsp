<select name="{{ $name }}{{ $multiple ? '[]' : '' }}" class="select2 {{ $isLtr ? 'ltr' : 'rtl' }}" {{ $multiple ? 'multiple' : '' }}>
    <option disabled>انتخاب کنید ...</option>
    @foreach($options as $key => $option)
        <option value="{{ $key }}" {{ in_array($key, json_decode($value, true)) ? 'selected' : '' }}>{{ $option }}</option>
    @endforeach
</select>
