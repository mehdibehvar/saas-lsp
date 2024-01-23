<form id="hook-login-form" data-cookie-value="{{ $hook->id }}" action="{{ $clientUrl.'/auth' }}"
      class="{{ $subClass }}card-body {{ $subClass }}gap-md ajax-form">
            <span class="{{ $subClass }}t-title-sm {{ $subClass }}text-primary {{ $subClass }}hr-line">
            <span class="{{ $subClass }}set-theme">ابتدا وارد سایت شوید</span>
        </span>
    <p class="{{ $subClass }}set-theme {{ $subClass }}t-text {{ $subClass }}mt-neg-md {{ $subClass }}text-center">
        برای  ورود به سایت از دکمه پایین استفاده کنید
    </p>
    <button class="{{ $subClass }}mx-auto" type="submit">
        ورود به سایت <span class="{{ $subClass }}d-flex {{ $subClass }}d-none-md"></span>
    </button>
</form>

<script src="{{ Vite::asset('resources/assets/js/clients/hook/shortcode-form-login.js') }}" type="module"></script>
