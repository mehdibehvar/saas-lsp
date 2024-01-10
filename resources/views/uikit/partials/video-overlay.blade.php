<section>
    <div class="header position-relative">
        <span class="title">Video Overlay</span>
    </div>
    <div class="content padding-x">
        <div class="row">
            <div class="col-lg-8">
                <div class="video-rating show">
                    <video id="video-js" class="video-js" controls
                           preload="auto"
                           data-setup='{}'>
                        <source
                            src="https://up.7learn.com/expertvid/php-intro.mp4"
                            type="video/mp4"/>
                        <p class="vjs-no-js">
                            جاوا‌اسکریپت غیرفعال می‌باشد
                        </p>
                    </video>
                    <form class="overlay">
                        <span class="title">نظرت در مورد این جلسه چی بود؟</span>
                        <div class="rates">
                            <input type="radio" name="rate" value="5" data-tooltip="عالی بود" data-placeholder="چه نکته ای یادگرفتی که می تونی با بقیه به اشتراک بذاری؟">
                            <input type="radio" name="rate" value="4" data-tooltip="خوب بود" data-placeholder="یه نکته کوچیک که از این جلسه یاد گرفتی به اشتراک بذار">
                            <input type="radio" name="rate" value="3" data-tooltip="نسبتا خوب بود" data-placeholder="نظرت رو در مورد این جلسه برامون بنویس ...">
                            <input type="radio" name="rate" value="2" data-tooltip="بد بود" data-placeholder="چه مواردی در این جلسه خوب نبود که باعث شد خیلی نظرت رو جلب نکنه؟">
                            <input type="radio" name="rate" value="1" data-tooltip="خیلی بد بود" data-placeholder="دقیقا چه چیزی در این جلسه بد بود؟ به ما بگو که برای رفعش اقدام کنیم">
                        </div>
                        <textarea class="d-none sm" name="comment_content"></textarea>
                        <button class="btn-outline-white sm btn-submit d-none">
                            ارسال و رفتن به جلسه بعد
                            <i class="si-arrow-left-r"></i>
                        </button>
                    </form>
                    <i class="close si-cross-r" data-tooltip="بستن"></i>
                </div>
            </div>
        </div>

        @push('scripts')
            @include('Script::video-js')
        @endpush
    </div>
</section>
