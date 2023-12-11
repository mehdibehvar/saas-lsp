<form action="{{ route('auth.login') }}" method="post"
      data-jsc="ajax-form" data-after-success="refresh" id="verification-form"
      class="card wizard-item card-verification {{ $class ?? '' }}">
    @csrf
    <input type="hidden" name="backurl" value="{{ url('') }}">
    <input type="hidden" name="input" value="" id="verification-user-input">
    <input type="hidden" name="auth_method" value="otp">

    <div class="header d-flex align-items-center">
        <button type="button" class="icon sm lg white btn-circle wizard-cta m-0"
                data-wizard=".card-auth">
            <i class="si-arrow-right-r"></i>
        </button>
        <h3 class="title">ثبت کد تایید</h3>
    </div>

    <div class="">
        @relativeInclude('_verify-opt-section')
        @relativeInclude('_submit-btn', ['content' => '<span>ورود</span><i class="si-arrow-left-r"></i>', 'callback' => 'submitVerificationForm'])
        @relativeInclude('_send-verification-code-btn', [
            'text' => '<span>ارسال مجدد (</span><span><span class="text-danger-85" data-start="120" data-jsc="countdown">120</span> ثانیه</span><span>)</span>',
            'attributes' => 'data-after-success="wizard" data-wizard=".card-verification"'
        ])
    </div>

</form>
