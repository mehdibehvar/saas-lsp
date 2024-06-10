<div class="verify-email">
        <div class="input-group">
            <label for="email">تایید ایمیل</label>
            <input id="email" type="text" name="input" style="background-color: #fff !important;"
                   @if($user->email_verified) disabled @endif value="{{ $user->email }}" class="ltr">
            @if($user->email_verified)
                <span class="btn text-success fw-700"><i class="si-check-r"></i></span>
            @else
                @relativeInclude('_send-verification-code-btn', [
                    'btn_id'=>'send_email_otp_btn',
                    'text' => '<span>ارسال کد</span>',
                    'attributes' => 'data-after-failed="failedSentToken" data-after-success="closure" data-fn="afterSentToken" data-before-send="addInputValue"',
                    'route' => safe_route('auth.email.update')
                ])
            @endif
        </div>
    </form>
    @if(!$user->email_verified)
        <form action="{{ safe_route('verification.fields.verify') }}" class="verify mt-3 d-none" id="email-form"
              method="post" data-jsc="ajax-form" data-after-success="closure" data-fn="verifyAction">
            @csrf

            <div class="d-flex flex-column" style="gap: calc(var(--base-gutter));">
                <input type="hidden" name="auth_method" value="OtpBased">
                <input type="hidden" name="input" value="{{ $user->email }}">

                @relativeInclude('_verify-opt-section', ['userLogin' => $user->email])
                @relativeInclude('_submit-btn', ['content' => '<span>تایید</span><i class="si-arrow-left-r"></i>', 'callback' => 'submitEmailForm','btn_id'=>'submit_email_btn'])
                @relativeInclude('_send-verification-code-btn', [
                     'btn_id'=>'send_email_otp_btn',
                    'text' => '<span>ارسال مجدد (</span><span class="text-danger-80" data-start="120" data-jsc="countdown">120</span><span>ثانیه</span><span>)</span>',
                    'attributes' => 'data-after-failed="failedSentToken" data-after-success="closure" data-fn="resendVerificationCode" data-before-send="addInputValue"',
                    'route' => safe_route('auth.email.update')
                ])
            </div>
        </form>
    @endif
</div>
