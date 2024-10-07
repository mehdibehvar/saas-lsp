@foreach($options as $key => $option)
    <label class="ms-3 {{ $isLtr ? 'ltr' : 'rtl' }}">
        <input type="radio" name="{{ $name }}" value="{{ $key }}" {{ $key == $value ? 'checked' : '' }}> {{ $option }}
    </label>
@endforeach
