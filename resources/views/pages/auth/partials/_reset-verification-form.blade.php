<form action="{{ safe_route('auth.reset-password.verify') }}" method="post"
      data-jsc="ajax-form" data-after-success="refresh" id="reset-verification-form"
      class="card wizard-item card-reset-verification {{ $class ?? '' }}">
    @csrf
    <input type="hidden" name="backurl" value="{{ safe_route('auth.reset-password.form') }}">
    <input type="hidden" name="input" value="" id="reset-verification-input">
    <input type="hidden" name="auth_method" value="otp">
    <input type="hidden" name="password-reset" value="1">

    <div class="header d-flex align-items-center">
        <button type="button" class="icon sm lg white btn-circle wizard-cta m-0"
                data-wizard=".card-reset">
            <i class="si-arrow-right-r"></i>
        </button>
        <h3 class="title">ثبت کد تایید</h3>
    </div>

    <div class="">
        @relativeInclude('_verify-opt-section')
        @relativeInclude('_submit-btn', ['content' => '<span>بازیابی</span><i class="si-arrow-left-r"></i>', 'callback' => 'submitVerificationForm','btn_id'=>'reset_verif_btn'])
        @relativeInclude('_send-verification-code-btn', [
            'btn_id'=>'send_reset_otp_btn',
            'text' => '<span>ارسال مجدد (</span><span><span class="text-danger-85" data-start="120" data-jsc="countdown">120</span> ثانیه</span><span>)</span>',
            'attributes' => 'data-after-success="wizard" data-wizard=".card-reset-verification"'
        ])
    </div>

</form>
