<div class="d-none ls-client-hook-shortcode ls-client-hook-card ls-client-hook-p-sm ls-client-hook-gap-md ls-client-hook-bordered" data-signal="{{ $clientUrl}}/hook/{{ $hook->slug }}/signal?type=view">
    <div class="row align-items-center g-4 g-md-5">
        <div class="col-xxl-6">
            <img class="ls-client-hook-banner" src="{{ storage_url($hook->banner) }}" alt="">
        </div>
        <div class="col-xxl-6">
            <span class="ls-client-hook-t-h2 ls-client-hook-t-hr ls-client-hook-responsive-xxl pt-0">
                {{ $hook->title_fa }}
            </span>
        </div>
    </div>
    <div class="ls-client-hook-t-text ls-client-hook-text-center">
        {!! $hook->short_description !!}
    </div>
    <span class="ls-client-hook-t-title-sm ls-client-hook-hr-line">
        <span>برای دریافت <span class="ls-client-hook-text-primary">{{ $hook->title_fa }}</span> فرم زیر رو پر کن</span>
    </span>
    <form class="ls-client-hook-form-grid-items ajax-form ls-client-hook-{{ count($hook->fields['inputs'])-1 }}" action="{{ $link }}" method="POST" data-jsc="ajax-form">
        @csrf
        @foreach($hook->fields['inputs'] as $input)
            @if($input['active'])
                <input type="{{ $input['type'] }}" name="{{ $input['name'] }}" placeholder="{{ $input['label'] }} را وارد کنید...">
            @endif
        @endforeach
        <button type="submit">
            ارسال و دریافت
        </button>
    </form>
</div>
<div class="ls-client-hook-shortcode ls-client-hook-card ls-client-hook-p-sm ls-client-hook-gap-md ls-client-hook-bordered" data-signal="{{ $clientUrl}}/hook/{{ $hook->slug }}/signal?type=view">
    <div class="row align-items-center g-4 g-md-5">
        <div class="col-xxl-6">
            <img class="ls-client-hook-banner" src="{{ storage_url($hook->banner) }}" alt="">
        </div>
        <div class="col-xxl-6">
            <span class="ls-client-hook-t-h2 ls-client-hook-t-hr ls-client-hook-responsive-xxl pt-0">
                {{ $hook->title_fa }}
            </span>
        </div>
    </div>
    <div class="ls-client-hook-t-text ls-client-hook-text-center">
        {!! $hook->short_description !!}
    </div>
    <span class="ls-client-hook-t-title-sm ls-client-hook-hr-line">
        <span>برای دریافت <span class="ls-client-hook-text-primary">{{ $hook->title_fa }}</span> فرم زیر رو پر کن</span>
    </span>
    <form class="ls-client-hook-form-grid-items ajax-form ls-client-hook-{{ count($hook->fields['inputs'])-1 }}" action="{{ $link }}" method="POST" data-jsc="ajax-form">
        @csrf
        @foreach($hook->fields['inputs'] as $input)
            @if($input['active'])
                <input type="{{ $input['type'] }}" name="{{ $input['name'] }}" placeholder="{{ $input['label'] }} را وارد کنید...">
            @endif
        @endforeach
        <button type="submit">
            ارسال و دریافت
        </button>
    </form>
</div>
<link rel="stylesheet" href="{{ Vite::asset('resources/assets/css/clients/hook/shortcode-simple/style.scss') }}">
<script src="{{ Vite::asset('resources/assets/js/clients/hook/shortcode.js') }}" type="module"></script>
