@foreach($item->attachments as $attachment)
    @if($attachment->type == \App\Core\Attachment\Enums\AttachmentType::MAIN_VIDEO)
        @if(!is_null($attachment->stream_id))
            <div id="slplayer" data-type="kavimo" data-media-id="{{$attachment->stream_id}}">
                @if(\App\Core\General\Services\Kavimo\KavimoService::is_ready_to_play($attachment->stream_id))
                    {!!$attachment->stream_embed_script!!}
                @else
                    <div class='mt-5 pt-5 text-center' style='color: #ec6d00;'>
                        بدلیل اختلالات اینترنتی برخی از درخواست ها به زیرساخت نگهداری ویدیوها با مشکل مواجه می شود<br>
                        ما در حال پیگیری و یا یافتن راهکار جایگزین برای رفع این مشکلات هستیم.<br>
                        موقتا می توانید با رفرش کردن صفحه برای نمایش ویدیو اقدام نمایید.<br>
                        بابت مشکل پیش آمده عذرخواهی می کنیم و از شکیبایی شما سپاسگزاریم
                    </div>
                    <script>setTimeout(function () {
                            window.location.reload(1);
                        }, 120000);</script>
                @endif
                @else
                    <video class="video-js app-product-video w-100 d-flex" controls preload="auto">
                        <source
                            src="{{ str_replace('/dev', '', $attachment->full_url) }}"
                            type="video/mp4"/>
                        <p class="vjs-no-js">
                            جاوا‌اسکریپت غیرفعال می‌باشد
                        </p>
                    </video>
        @endif
    @endif
@endforeach
