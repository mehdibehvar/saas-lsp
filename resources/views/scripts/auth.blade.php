<script src="{{ asset('js/auth.js?v=2') }}"></script>
@if(setting('google_recaptcha_v3_status'))
    <script src="https://www.google.com/recaptcha/api.js?hl={{ config('app.locale') }}"
            async="" defer=""></script>
@endif
