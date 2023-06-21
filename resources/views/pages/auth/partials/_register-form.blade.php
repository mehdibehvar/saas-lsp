<form class="content tab-content " action="{{ route('auth.register') }}" autocomplete="off"
      method="post" data-jsc="ajax-form" data-after-success="refresh">
    @csrf

    <i class="icon si-tablet-r"></i>
    <h3 class="title">ثبت نام</h3>

    @php($availableRegistrationFields = config('platform.available_registration_fields'))
    @php($registrationFields = json_decode(setting('registration_fields', "[]"), true) ?? [])
    @php(sort($registrationFields))
    @if(count($registrationFields) > 0)
        @foreach($registrationFields as $field)
            @if($field == 'password')
                <div class="inputs">
                    <div class="input lg">
                        <input type="password" name="password" class="ltr" autocomplete="new">
                        <label>رمز عبور</label>
                    </div>
                </div>

                <div class="inputs">
                    <div class="input lg">
                        <input type="password" name="password_confirmation" class="ltr" autocomplete="new">
                        <label>تکرار رمز عبور</label>
                    </div>
                </div>
            @else
                <div class="inputs">
                    <div class="input lg">
                        <input type="{{ $field == 'email' ? 'email' : 'text' }}" class="{{ in_array($field, ['email', 'mobile']) ? 'ltr' : '' }}"
                               name="{{ $field }}" autocomplete="new">
                        <label>{{ $availableRegistrationFields[$field] ?? $field }}</label>
                    </div>
                </div>
            @endif
        @endforeach
    @endif

    <button class="btn-primary w-100"><span>ثبت نام</span><i class="si-arrow-left-r"></i></button>
</form>
