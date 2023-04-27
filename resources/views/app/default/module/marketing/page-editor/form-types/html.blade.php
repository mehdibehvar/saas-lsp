<div class="col-12 ltr">
    <textarea name="content" rows="3" class="ltr d-none hljs-content">{!! $metadata->meta_value->content ?? ($default_value ?? null) !!}</textarea>
    <pre><code contenteditable="true" class="hljs language-html" style="unicode-bidi:unset">{{ $metadata->meta_value->content ?? ($default_value ?? null) }}</code></pre>
</div>
@include('AppScript::highlight')
<script>
    jQuery(document).ready(function () {
        document.querySelectorAll('pre code').forEach((el) => {
            hljs.highlightElement(el);
        });

        $(document).on('keyup', '.hljs', function () {
            let _this = $(this),
                content = _this.clone().text();
            $('.hljs-content').html(content);
        })
    })
</script>
