@foreach($startItemTransformer['item']->attachments as $attachment)
    @if($attachment->type == \App\Core\Attachment\Enums\AttachmentType::MAIN_VIDEO)
        <div class="video-screen"
             data-drm-text="{{ $startItemTransformer['enrollment']->user->mobile ?? $startItemTransformer['enrollment']->user->email }}"
             data-product-item-id="{{$startItemTransformer['item']['id']}}"
             data-enrollment-id="{{$startItemTransformer['enrollment']['id']}}"
             data-prefix-domain="{{config('app.url')}}"
        >
            <!-- video player -->
            @if(!is_null($attachment->stream_id))
                @if($attachment->stream_embed_script)
                    <div id="slplayer" class="position-relative">
                        {!!$attachment->stream_embed_script!!}
                    </div>
                @else
                    <div class='mt-5 pt-5 text-center' style='color: #ec6d00;'>
                        بدلیل اختلالات اینترنتی برخی از درخواست ها به زیرساخت نگهداری ویدیوها با مشکل مواجه می
                        شود<br>
                        ما در حال پیگیری و یا یافتن راهکار جایگزین برای رفع این مشکلات هستیم.<br>
                        موقتا می توانید با رفرش کردن صفحه برای نمایش ویدیو اقدام نمایید.<br>
                        بابت مشکل پیش آمده عذرخواهی می کنیم و از شکیبایی شما سپاسگزاریم
                    </div>
                    <script>setTimeout(function () {
                            window.location.reload(1);
                        }, 120000);</script>
                @endif
            @else
                <video id="video-js" class="video-js w-100" controls preload="auto" data-setup='{}'>
                    <source src="{{ str_replace('/dev', '', $attachment->full_url) }}" type="video/mp4" />
                    <p class="vjs-no-js">
                        To view this video please enable JavaScript, and consider upgrading to a
                        web browser that
                        <a href="https://videojs.com/html5-video-support/" target="_blank">
                            supports HTML5 video
                        </a>
                    </p>
                </video>
                @include('Script::video-js')
            @endif
            @if(!$startItemTransformer['item']?->log?->completed_at)
                @relativeInclude('_video-feedback-overlay')
            @endif
        </div>
    @endif
@endforeach
