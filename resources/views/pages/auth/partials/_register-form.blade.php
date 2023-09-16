<form class="content tab-content " action="{{ route('auth.register') }}" autocomplete="off" id="register-form"
      method="post" data-jsc="ajax-form" data-after-success="refresh">
    @csrf
    <input type="hidden" name="auth_method" value="password">
    <input type="hidden" name="backurl" value="{{ url('') }}">

    <i class="icon si-tablet-r"></i>
    <h3 class="title">ثبت نام</h3>

    @php($availableRegistrationFields = config('platform.available_registration_fields'))
    @php($registrationFields = get_registration_fields())
    @foreach($registrationFields as $field)
        @if(in_array($field, ['password', 'sex']))
            @continue
        @endif
        <div class="inputs">
            <div class="input lg">
                <input type="{{ $field == 'email' ? 'email' : 'text' }}" class="{{ in_array($field, ['email', 'mobile']) ? 'ltr' : '' }}"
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
                <input type="password" name="password" class="ltr" autocomplete="new-password">
                <label>رمز عبور</label>
            </div>
        </div>
        <div class="inputs">
            <div class="input lg">
                <input type="password" name="password_confirmation" class="ltr" autocomplete="new-password">
                <label>تکرار رمز عبور</label>
            </div>
        </div>
    @endif

    @if(setting('google_recaptcha_v3_status') && app()->isProduction())
        {!! \Anhskohbo\NoCaptcha\Facades\NoCaptcha::displaySubmit('register-form', '<span>ثبت نام</span><i class="si-arrow-left-r"></i>', ['data-size' => 'invisible', 'class' => 'btn-primary w-100']) !!}

        {!! \Anhskohbo\NoCaptcha\Facades\NoCaptcha::renderJs(config('app.locale')) !!}
    @else
        <button class="btn-primary w-100"><span>ثبت نام</span><i class="si-arrow-left-r"></i></button>
    @endif
</form>
