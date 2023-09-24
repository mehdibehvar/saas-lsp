<form class="card card-reset wizard-item active" action="{{ route('verification.send.code') }}" id="reset-form"
      method="post" data-jsc="ajax-form" data-after-success="wizard" data-wizard=".card-verification">
    @csrf
    <input type="hidden" name="auth_method" value="OtpBased">
    <input type="hidden" name="backurl" value="{{ route('auth.reset-password.form') }}">

    <i class="icon si-tablet-r"></i>
    <h3 class="title">بازیابی رمز عبور</h3>

    <div class="">
        <div class="inputs">
            <div class="input lg">
                <input type="text" name="input"
                       class="ltr en-number {{ setting('google_recaptcha_v3_status') ? 'recaptcha-submit' : '' }}">
                <label>{{ auth_label() }}</label>
            </div>
        </div>

        @relativeInclude('_submit-btn', ['content' => '<span>بازیابی</span><i class="si-arrow-left-r"></i>', 'callback' => 'submitResetForm'])
    </div>
</form>
