<div class="verify-mobile mb-3">
        <div class="input-group">
            <label for="mobile">تایید موبایل</label>
            <input id="mobile" type="text" name="input" style="background-color: #fff !important;"
                   @if($user->mobileVerified()) disabled @endif value="{{ $user->mobile }}" class="ltr">
            @if($user->mobileVerified())
                <span class="btn text-success fw-700"><i class="si-check-r"></i></span>
            @else
                @relativeInclude('_send-verification-code-btn', [
                    'text' => '<span>ارسال کد</span>',
                    'attributes' => 'data-after-failed="failedSentToken" data-after-success="closure" data-fn="afterSentToken" data-before-send="addInputValue"',
                    'route' => safe_route('auth.mobile.update')
                ])
            @endif
        </div>
    </form>
    @if(!$user->mobileVerified())
        <form action="{{ safe_route('verification.fields.verify') }}" class="verify mt-3 d-none" id="mobile-form"
              method="post" data-jsc="ajax-form" data-after-success="closure" data-fn="verifyAction">
            @csrf

            <div class="d-flex flex-column" style="gap: calc(var(--base-gutter));">
                <input type="hidden" name="auth_method" value="OtpBased">
                <input type="hidden" name="input" value="{{ $user->mobile }}">

                @relativeInclude('_verify-opt-section', ['userLogin' => $user->mobile])
                @relativeInclude('_submit-btn', ['content' => '<span>تایید</span><i class="si-arrow-left-r"></i>', 'callback' => 'submitMobileForm'])
                @relativeInclude('_send-verification-code-btn', [
                    'text' => '<span>ارسال مجدد (</span><span class="text-danger-80" data-start="120" data-jsc="countdown">120</span><span>ثانیه</span><span>)</span>',
                    'attributes' => 'data-after-failed="failedSentToken" data-after-success="closure" data-fn="resendVerificationCode" data-before-send="addInputValue"',
                    'route' => safe_route('auth.mobile.update')
                ])
            </div>
        </form>
    @endif
</div>
