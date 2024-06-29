@foreach($startItemTransformer['item']->getMedia('*') as $media)
    @if($media->collection_name == \App\Core\Media\Enums\MediaCollectionEnum::VIDEO->value)
        <div class="video-screen"
             data-drm-text="{{ $startItemTransformer['enrollment']->user->mobile ?? $startItemTransformer['enrollment']->user->email }}"
             data-product-item-id="{{$startItemTransformer['item']['id']}}"
             data-enrollment-id="{{$startItemTransformer['enrollment']['id']}}"
             data-prefix-domain="{{config('app.url')}}"
        >
            <!-- video player -->
            @if(!is_null($media->stream_id))
                @if($media->stream_embed_script)
                    <div id="slplayer" class="position-relative">
                        {!!$media->stream_embed_script!!}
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
                <video id="video-js" class="video-js w-100 vjs-16-9" controls preload="auto">
                    <source src="{{ $media->full_path_url }}" type="video/mp4" />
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
