<div class="ls-client-hook-shortcode ls-client-hook-card" data-signal="{{ $clientUrl}}/hook/{{ $hook->slug }}/signal?type=view" data-type="">
    <div class="row align-items-center">
        <div class="col-lg-6">
            <div class="ls-client-hook-shape-side">
                <img class="banner" src="{{ storage_url($hook->banner) }}" alt="">
            </div>
        </div>
        <div class="col-lg-6">
            <h2 class="ls-client-hook-t-h2 ls-client-hook-t-hr">
                {{ $hook->title_fa }}
            </h2>
        </div>
    </div>
    <p class="ls-client-hook-t-text">
        {!! $hook->short_description !!}
    </p>
    <span class="ls-client-hook-t-title-sm ls-client-hook-hr-line">
        برای دریافت <span class="ls-client-hook-text-primary">{{ $hook->title_fa }}</span> فرم زیر رو پر کن
    </span>
    <form class="grid-items ajax-form" action="{{ $link }}" method="POST" data-jsc="ajax-form">
        @csrf
        @foreach($hook->fields['inputs'] as $input)
            @if($input['active'])
                <div>
                    <label for="">{{ $input['label'] }}</label>
                    <input type="{{ $input['type'] }}" name="{{ $input['name'] }}">
                </div>
            @endif
        @endforeach
        <button class="ls-client-hook-btn" type="submit">
            ارسال و دریافت <span class="ls-client-hook-d-flex ls-client-hook-d-none-md">{{ $hook->title_fa }}</span>
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M9.60854 4.55806C9.85262 4.80213 9.85262 5.19786 9.60854 5.44194L5.67551 9.375H15.8333C16.1785 9.375 16.4583 9.65483 16.4583 10C16.4583 10.3452 16.1785 10.625 15.8333 10.625H5.67551L9.60854 14.5581C9.85262 14.8022 9.85262 15.1978 9.60854 15.4419C9.36446 15.686 8.96879 15.686 8.72471 15.4419L3.72468 10.4419C3.48061 10.1978 3.48061 9.80216 3.72468 9.55808L8.72471 4.55806C8.96879 4.31398 9.36446 4.31398 9.60854 4.55806Z" fill="var(--primary)"/>
            </svg>
        </button>
    </form>
</div>
<script src="{{ Vite::asset('resources/assets/js/clients/hook/shortcode.js') }}" type="module"></script>
