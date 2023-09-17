<button type="button" class="btn-outline-primary w-100 send-code {{ setting('google_recaptcha_v3_status') ? 'g-recaptcha' : '' }}"
        {!! setting('google_recaptcha_v3_status') ? 'data-callback="sendVerificationCode" data-size="invisible" data-sitekey="'.config('captcha.sitekey').'"' : 'data-jsc="ajax-request"' !!}
        {!! $attributes !!} data-ajax='{"route":"{{ route('verification.send.code') }}"}'>
    <i class="{{ isset($icon) && $icon ? $icon : 'si-comment-text-r' }}"></i>
    {!! $text !!}
</button>
