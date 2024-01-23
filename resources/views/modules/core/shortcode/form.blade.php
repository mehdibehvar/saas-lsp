<?php
    $subClass = 'ls-client-hook-';
    ?>
<div class="d-none {{ $subClass }}shortcode {{ $subClass }}card {{ $subClass }}p-sm {{ $subClass }}gap-md {{ $subClass }}bordered hook-signal" data-hook-signal="{{ $clientUrl}}/hook/{{ $hook->slug }}/signal?type=view">
    <div class="row align-items-center g-4 g-md-5">
        <div class="col-xxxl-6">
            <img class="{{ $subClass }}banner {{ $subClass }}m-0" src="{{ storage_url($hook->banner) }}" alt="">
        </div>
        <div class="col-xxxl-6">
            <span class="{{ $subClass }}set-theme {{ $subClass }}t-h3 {{ $subClass }}t-hr {{ $subClass }}responsive-xxxl {{ $subClass }}pt-0">
                {{ $hook->title_fa }}
            </span>
        </div>
    </div>
    <div class="{{ $subClass }}set-theme {{ $subClass }}t-tags">
        {!! $hook->short_description !!}
    </div>
    @if($showLoginForm)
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
    @else
        <div class="{{ $subClass }}card-body {{ $subClass }}gap-md" id="section-form">
        <span class="{{ $subClass }}t-title-sm {{ $subClass }}hr-line">
        <span class="{{ $subClass }}set-theme">برای دریافت <span class="{{ $subClass }}text-primary">{{ $hook->title_fa }}</span> فرم زیر رو پر کن</span>
    </span>
            <form class="{{ $subClass }}form-grid-items ajax-form {{ $subClass }}{{ count($hook->fields['inputs'])-1 }}"
            @if($hook['fields']['conditions']['hook_download_type'] == 'sendable')
                @include('modules.core.shortcode.hook._partials._form-sendable-attribute')
                @else
                @include('modules.core.shortcode.hook._partials._form-showable-attribute')
                @endif
            >
                @csrf
                @if($hook['fields']['conditions']['hook_download_type'] != 'sendable')
                    <input type="hidden" name="from" value="shortcode">
                @endif
                @foreach(array_reverse($hook->fields['inputs']) as $input)
                    @if($input['active'])
                        <input type="{{ $input['type'] }}" name="{{ $input['name'] }}" placeholder="{{ $input['label'] }} را وارد کنید...">
                    @endif
                @endforeach
                <button type="submit">
                    ارسال و دریافت
                </button>
            </form>
        </div>
    @endif
</div>
<div class="{{ $subClass }}shortcode {{ $subClass }}theme {{ $subClass }}card {{ $subClass }}inline {{ $subClass }}flex-wrap {{ $subClass }}justify-content-space-between {{ $subClass }}bordered hook-signal" data-hook-signal="{{ $clientUrl}}/hook/{{ $hook->slug }}/signal?type=view">
    <div class="{{ $subClass }}card-body {{ $subClass }}inline {{ $subClass }}flex-wrap-md">
        <img class="{{ $subClass }}banner {{ $subClass }}sm {{ $subClass }}m-0 {{ $subClass }}mx-auto-md" src="{{ storage_url($hook->banner) }}" alt="">
        <div class="{{ $subClass }}card-body {{ $subClass }}gap-sm {{ $subClass }}text-center-md {{ $subClass }}flex-grow-1">
            <span class="{{ $subClass }}set-theme {{ $subClass }}t-title {{ $subClass }}fw-800 {{ $subClass }}text-primary">{{ $hook->title_fa }}</span>
            <small class="{{ $subClass }}set-theme {{ $subClass }}t-text {{ $subClass }}op-65">راهنمایی جامع برای تمام نیازهای شما</small>
        </div>
    </div>
    <button class="{{ $subClass }}me-auto {{ $subClass }}ms {{ $subClass }}mx-auto-xxxl">
        دانلود
    </button>
</div>
<link rel="stylesheet" href="{{ Vite::asset('resources/assets/css/clients/hook/shortcode-native/style.scss') }}">
<script src="{{ Vite::asset('resources/assets/js/clients/hook/shortcode.js') }}" type="module"></script>
