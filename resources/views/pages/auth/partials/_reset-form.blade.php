<form class="card card-reset wizard-item active" action="{{ route('verification.send.code') }}" id="reset-form"
      method="post" data-jsc="ajax-form" data-after-success="wizard" data-wizard=".card-verification">
    @csrf
    <input type="hidden" name="auth_method" value="OtpBased">

    <i class="icon si-tablet-r"></i>
    <h3 class="title">بازیابی رمز عبور</h3>

    <div class="">
        <div class="inputs">
            <div class="input lg">
                <input type="text" name="input" class="ltr">
                <label>{{ auth_label() }}</label>
            </div>
        </div>

        @if(setting('google_recaptcha_v3_status') && app()->isProduction())
            {!! \Anhskohbo\NoCaptcha\Facades\NoCaptcha::displaySubmit('reset-form', '<span>بازیابی</span><i class="si-arrow-left-r"></i>', ['data-size' => 'invisible', 'class' => 'btn-primary w-100']) !!}

            {!! \Anhskohbo\NoCaptcha\Facades\NoCaptcha::renderJs(config('app.locale')) !!}
        @else
            <button class="btn-primary w-100"><span>بازیابی</span><i class="si-arrow-left-r"></i></button>
        @endif
    </div>
</form>
