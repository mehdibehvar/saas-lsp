@foreach($options as $key => $option)
    <label class="ms-3 {{ $isLtr ? 'ltr' : 'rtl' }}">
        <input type="checkbox" name="{{ $name }}[]" value="{{ $key }}" {{ in_array($key, json_decode($value, true)) ? 'checked' : '' }}> {{ $option }}
    </label>
@endforeach
