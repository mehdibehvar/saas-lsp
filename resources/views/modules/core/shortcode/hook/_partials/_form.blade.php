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
