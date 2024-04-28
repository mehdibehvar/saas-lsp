<div class="content tab-content {{ isset($tab) && $tab === 'register' ? 'active' : '' }}"
     action="{{ safe_route('auth.register') }}" autocomplete="off" id="register-form"
      method="post" data-jsc="ajax-form" data-after-success="refresh">
    @csrf
    <input type="hidden" name="auth_method" value="password">
    <input type="hidden" name="backurl" value="{{ url('') }}">

    <i class="icon si-user-plus-r"></i>
    <h3 class="title">عضویت در سایت</h3>

    @php($availableRegistrationFields = config('platform.available_registration_fields'))
    @php($registrationFields = get_registration_fields())
    @foreach($registrationFields as $field)
        @if(in_array($field, ['password', 'sex']))
            @continue
        @endif
        <div class="inputs">
            <div class="input lg">
                <input type="{{ $field == 'email' ? 'email' : 'text' }}"
                       class="{{ in_array($field, ['email', 'mobile']) ? 'ltr' : '' }} {{ setting('google_recaptcha_v3_status') ? 'recaptcha-submit' : '' }}"
                       name="{{ $field }}" autocomplete="new">
                <label>{{ $availableRegistrationFields[$field] ?? $field }}</label>
            </div>
        </div>
    @endforeach
    @if(in_array('sex', $registrationFields))
        <select class="" name="sex">
            <option value="" disabled selected>جنسیت</option>
            <option value="male">آقا</option>
            <option value="female">خانوم</option>
        </select>
    @endif
    @if(in_array('password', $registrationFields))
        <div class="inputs">
            <div class="input lg">
                <input type="password" name="password"
                       class="ltr {{ setting('google_recaptcha_v3_status') ? 'recaptcha-submit' : '' }}"
                       autocomplete="new-password">
                <label>رمز عبور</label>
            </div>
        </div>
        <div class="inputs">
            <div class="input lg">
                <input type="password" name="password_confirmation" class="ltr {{ setting('google_recaptcha_v3_status') ? 'recaptcha-submit' : '' }}"
                       autocomplete="new-password">
                <label>تکرار رمز عبور</label>
            </div>
        </div>
    @endif

    @relativeInclude('_submit-btn', ['content' => '<span>عضویت در سایت</span><i class="si-arrow-left-r"></i>', 'callback' => 'submitRegisterForm'])
</div>
