<script src="{{ Vite::asset('resources/assets/js/auth.js') }}" type="module"></script>
@if(setting('google_recaptcha_v3_status'))
    <script src="https://www.google.com/recaptcha/api.js?render={{ config('captcha.sitekey') }}&hl={{ config('app.locale') }}"
            async="" defer=""></script>
@endif
