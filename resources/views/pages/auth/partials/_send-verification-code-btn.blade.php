<button id="{{ $btn_id }}" type="button" class="btn-outline-primary w-100 send-code"
        {!! setting('google_recaptcha_v3_status') ? 'onclick="sendVerificationCode(this)" data-size="invisible" data-sitekey="'.config('captcha.sitekey').'"' : 'data-jsc="ajax-request"' !!}
        {!! $attributes !!} data-ajax='{"route":"{{ $route ?? safe_route('verification.send.code') }}"}'>
    <i class="{{ isset($icon) && $icon ? $icon : 'si-comment-text-r' }}"></i>
    {!! $text !!}
</button>
