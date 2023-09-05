@foreach($item->attachments as $attachment)
    @if($attachment->type == \App\Core\Attachment\Enums\AttachmentType::MAIN_VIDEO)




                    <div class="video-screen">

                        <!-- video player -->
                        @if(!is_null($attachment->stream_id))
                            <div id="slplayer" data-type="kavimo" data-media-id="{{$attachment->stream_id}}" class="position-relative">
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
                                    <video
                                        class="video-js w-100"
                                        controls
                                        preload="auto"
                                        data-setup='{}'>
                                        <source src="{{ str_replace('/dev', '', $attachment->full_url) }}" type="video/mp4"></source>
                                        <p class="vjs-no-js">
                                            To view this video please enable JavaScript, and consider upgrading to a
                                            web browser that
                                            <a href="https://videojs.com/html5-video-support/" target="_blank">
                                                supports HTML5 video
                                            </a>
                                        </p>
                                    </video>
                                @endif
{{--                            </div>--}}
                        @if(!$item?->log?->completed_at)
                                        <form class="overlay" data-jsc="ajax-form" method="post"
                                              action="{{ route('me.enrollment.complete-item', [$product->id, $item->id]) }}"
                                              data-after-success="refresh"
                                        >
                                            @csrf
                                            @method('PUT')
                                            <span class="title">نظرت در مورد این جلسه چی بود؟</span>
                                            <div class="rates">
                                                <input type="radio" name="rate" value="5" class="hearts" data-tooltip="عالی بود" data-placeholder="چه نکته ای یادگرفتی که می تونی با بقیه به اشتراک بذاری؟">
                                                <input type="radio" name="rate" value="4" class="smile" data-tooltip="خوب بود" data-placeholder="یه نکته کوچیک که از این جلسه یاد گرفتی به اشتراک بذار">
                                                <input type="radio" name="rate" value="3" class="meh" data-tooltip="نسبتا خوب بود" data-placeholder="نظرت رو در مورد این جلسه برامون بنویس ...">
                                                <input type="radio" name="rate" value="2" class="confused" data-tooltip="بد بود" data-placeholder="چه مواردی در این جلسه خوب نبود که باعث شد خیلی نظرت رو جلب نکنه؟">
                                                <input type="radio" name="rate" value="1" class="frown" data-tooltip="خیلی بد بود" data-placeholder="دقیقا چه چیزی در این جلسه بد بود؟ به ما بگو که برای رفعش اقدام کنیم">
                                            </div>
                                            <textarea class="d-none sm" name="comment" placeholder="شروع به نوشتن کنید..."></textarea>
                                            <button type="submit" class="btn-primary sm btn-submit d-none">
                                                {{ !is_null($item->next()) ? 'ارسال و رفتن به جلسه بعد' : 'ارسال نظر' }}
                                                <i class="si-arrow-left-r"></i>
                                            </button>
                                        </form>
                                        <i class="close si-cross-r" data-tooltip="بستن"></i>
                        @endif
                    </div>


    @endif
@endforeach
