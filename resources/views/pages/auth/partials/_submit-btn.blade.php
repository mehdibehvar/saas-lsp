@if(setting('google_recaptcha_v3_status'))
    <button class="g-recaptcha btn-primary w-100 btn-submit" type="button" data-size="invisible"
            data-callback="{{ $callback }}" data-sitekey="{{ config('captcha.sitekey') }}">
        {!! $content !!}
    </button>
@else
    <button class="btn-primary w-100 btn-submit">{!! $content !!}</button>
@endif
