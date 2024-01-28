<div class="list lg inline b-0 hoverable-list padding-top">
    @foreach($hooks as $hook)
        <span>
            <i class="icon si-anchor"></i>
            <span>{{ $hook->title_fa }}</span>
            <span class="sm copy-toast  row-icon btn-circle si-external-link-2-r me-auto" data-jsc="copy"
                  data-value="{{ $hook->landing_url }}"></span>
            <span class="sm copy-toast  row-icon btn-circle si-code-r" data-jsc="copy"
                  data-value="{{ $hook->form_short_code }}"></span>
            <span class="sm copy-toast  row-icon btn-circle si-terminal" data-jsc="copy"
                  data-value="{{ $hook->button_short_code }}"></span>
            <span class="sm copy-toast  row-icon btn-circle si-captions-r" data-jsc="copy"
                  data-value="{{ $hook->inline_short_code }}"></span>
        </span>
    @endforeach
    @if(sizeof($hooks) == 0)
        <span class="text-secondary-30 justify-content-center">
            <span>هیچ قلاب مرتبطی یافت نشد!</span>
        </span>
    @endif
</div>
